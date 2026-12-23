<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\RepairJob;
use App\Models\RepairJobPart;
use App\Models\Setting;
use App\Models\StockMovement;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RepairJobController extends Controller
{
    public function index(Request $request)
    {
        $query = RepairJob::with(['customer', 'technician']);

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('job_number', 'like', "%{$q}%")
                ->orWhere('serial_number', 'like', "%{$q}%")
                ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$q}%")));
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }
        if ($tech = $request->integer('technician_id')) {
            $query->where('assigned_technician_id', $tech);
        }

        $jobs = $query->orderByDesc('date_received')->orderByDesc('id')
            ->paginate(15)->withQueryString();

        $technicians = User::role(['Super Admin', 'Admin', 'Technical Officer'])
            ->orderBy('name')->get(['id', 'name']);

        $summary = [
            'open'      => RepairJob::whereNotIn('status', ['delivered', 'cancelled'])->count(),
            'in_progress'=> RepairJob::whereIn('status', ['under_diagnosis', 'in_progress', 'awaiting_parts'])->count(),
            'delivered' => RepairJob::where('status', 'delivered')->count(),
            'total'     => RepairJob::count(),
        ];

        return view('repair_jobs.index', compact('jobs', 'technicians', 'summary'));
    }

    public function create(Request $request)
    {
        return view('repair_jobs.create', [
            'job'         => new RepairJob([
                'date_received' => now(),
                'status'        => 'received',
                'customer_id'   => $request->integer('customer_id') ?: null,
            ]),
            'customers'   => Customer::where('status', 'active')->orderBy('name')->get(['id', 'name', 'reference']),
            'technicians' => User::role(['Super Admin', 'Admin', 'Technical Officer'])->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['job_number'] = RepairJob::generateNumber();

        $job = RepairJob::create($data);

        return redirect()->route('repair-jobs.show', $job)
            ->with('success', "Repair job {$job->job_number} created.");
    }

    public function show(RepairJob $repairJob)
    {
        $repairJob->load(['customer', 'technician', 'parts.product']);
        $technicians = User::role(['Super Admin', 'Admin', 'Technical Officer'])->orderBy('name')->get(['id', 'name']);
        $products    = Product::where('status', 'active')->orderBy('name')->get(['id', 'name', 'sku', 'selling_price', 'quantity_in_stock']);

        $subtotal = (float) $repairJob->labor_cost + (float) $repairJob->parts_cost;
        $total = $subtotal > 0 ? $subtotal : (float) $repairJob->repair_cost;

        return view('repair_jobs.show', compact('repairJob', 'technicians', 'products', 'subtotal', 'total'));
    }

    public function edit(RepairJob $repairJob)
    {
        return view('repair_jobs.edit', [
            'job'         => $repairJob,
            'customers'   => Customer::orderBy('name')->get(['id', 'name', 'reference']),
            'technicians' => User::role(['Super Admin', 'Admin', 'Technical Officer'])->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, RepairJob $repairJob)
    {
        $data = $this->validated($request);
        $repairJob->update($data);

        return redirect()->route('repair-jobs.show', $repairJob)->with('success', 'Repair job updated.');
    }

    public function destroy(RepairJob $repairJob)
    {
        if ($repairJob->status === 'delivered') {
            return back()->with('error', 'Delivered jobs cannot be deleted.');
        }
        $repairJob->parts()->delete();
        $repairJob->delete();
        return redirect()->route('repair-jobs.index')->with('success', 'Repair job deleted.');
    }

    public function updateStatus(Request $request, RepairJob $repairJob)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([
                'received', 'under_diagnosis', 'awaiting_customer_approval',
                'awaiting_parts', 'in_progress', 'completed',
                'ready_for_collection', 'delivered', 'cancelled',
            ])],
        ]);
        $update = ['status' => $data['status']];
        if ($data['status'] === 'delivered') {
            $update['delivered_at'] = now();
        }
        $repairJob->update($update);
        return back()->with('success', 'Status updated to ' . str_replace('_', ' ', $data['status']) . '.');
    }

    public function addPart(Request $request, RepairJob $repairJob)
    {
        $data = $request->validate([
            'product_id' => ['nullable', 'exists:products,id'],
            'part_name'  => ['required', 'string', 'max:255'],
            'quantity'   => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($data, $repairJob) {
            // If a product is selected, deduct stock and record a movement
            if (! empty($data['product_id'])) {
                $product = Product::lockForUpdate()->find($data['product_id']);
                if ($product) {
                    $before = $product->quantity_in_stock;
                    $after  = $before - $data['quantity'];
                    if ($after < 0) {
                        throw new \RuntimeException("Insufficient stock for {$product->name} (have {$before}, need {$data['quantity']})");
                    }
                    $product->update(['quantity_in_stock' => $after]);
                    StockMovement::create([
                        'product_id'     => $product->id,
                        'type'           => 'sale',
                        'quantity'       => $data['quantity'],
                        'balance_before' => $before,
                        'balance_after'  => $after,
                        'reason'         => "Repair job {$repairJob->job_number}",
                        'reference'      => $repairJob->job_number,
                        'user_id'        => auth()->id(),
                    ]);
                }
            }

            $total = $data['quantity'] * $data['unit_price'];
            RepairJobPart::create([
                'repair_job_id' => $repairJob->id,
                'product_id'    => $data['product_id'] ?? null,
                'part_name'     => $data['part_name'],
                'quantity'      => $data['quantity'],
                'unit_price'    => $data['unit_price'],
                'total'         => $total,
            ]);

            // Recalculate parts cost
            $partsCost = $repairJob->parts()->sum('total');
            $repairJob->update(['parts_cost' => $partsCost, 'repair_cost' => $partsCost + $repairJob->labor_cost]);
        });

        return back()->with('success', 'Part added.');
    }

    public function removePart(RepairJob $repairJob, RepairJobPart $part)
    {
        abort_unless($part->repair_job_id === $repairJob->id, 404);

        DB::transaction(function () use ($repairJob, $part) {
            // Return stock if the part came from a product
            if ($part->product_id) {
                $product = Product::lockForUpdate()->find($part->product_id);
                if ($product) {
                    $before = $product->quantity_in_stock;
                    $after  = $before + $part->quantity;
                    $product->update(['quantity_in_stock' => $after]);
                    StockMovement::create([
                        'product_id'     => $product->id,
                        'type'           => 'return',
                        'quantity'       => $part->quantity,
                        'balance_before' => $before,
                        'balance_after'  => $after,
                        'reason'         => "Removed from repair job {$repairJob->job_number}",
                        'reference'      => $repairJob->job_number,
                        'user_id'        => auth()->id(),
                    ]);
                }
            }
            $part->delete();

            $partsCost = $repairJob->parts()->sum('total');
            $repairJob->update(['parts_cost' => $partsCost, 'repair_cost' => $partsCost + $repairJob->labor_cost]);
        });

        return back()->with('success', 'Part removed & stock restored.');
    }

    public function generateInvoice(RepairJob $repairJob)
    {
        if ($repairJob->status === 'cancelled') {
            return back()->with('error', 'Cannot invoice a cancelled job.');
        }

        $existing = Invoice::where('reference_type', RepairJob::class)
            ->where('reference_id', $repairJob->id)->first();
        if ($existing) {
            return redirect()->route('invoices.show', $existing)
                ->with('success', 'Invoice already exists.');
        }

        $invoice = DB::transaction(function () use ($repairJob) {
            $subtotal = (float) $repairJob->labor_cost + (float) $repairJob->parts_cost;
            if ($subtotal <= 0) $subtotal = (float) $repairJob->repair_cost;

            $invoice = Invoice::create([
                'invoice_number'      => Invoice::generateNumber(),
                'customer_id'         => $repairJob->customer_id,
                'invoice_type'        => 'computer_repair',
                'invoice_date'        => now(),
                'due_date'            => now()->addDays((int) Setting::get('payment_terms_days', 7)),
                'subtotal'            => $subtotal,
                'discount'            => 0,
                'tax'                 => 0,
                'total'               => $subtotal,
                'amount_paid'         => 0,
                'outstanding_balance' => $subtotal,
                'status'              => 'unpaid',
                'notes'               => "Repair job {$repairJob->job_number} — {$repairJob->device_type}",
                'reference_type'      => RepairJob::class,
                'reference_id'        => $repairJob->id,
            ]);

            InvoiceItem::create([
                'invoice_id'  => $invoice->id,
                'description' => "Repair labour — {$repairJob->device_type} {$repairJob->brand} {$repairJob->model}",
                'quantity'    => 1,
                'unit_price'  => $repairJob->labor_cost,
                'discount'    => 0,
                'total'       => $repairJob->labor_cost,
            ]);

            foreach ($repairJob->parts as $p) {
                InvoiceItem::create([
                    'invoice_id'  => $invoice->id,
                    'description' => "Part: {$p->part_name} (x{$p->quantity})",
                    'quantity'    => $p->quantity,
                    'unit_price'  => $p->unit_price,
                    'discount'    => 0,
                    'total'       => $p->total,
                ]);
            }

            $invoice->updateTotals();

            return $invoice;
        });

        return redirect()->route('invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} generated for {$repairJob->job_number}.");
    }

    public function card(RepairJob $repairJob)
    {
        $repairJob->load(['customer', 'technician', 'parts']);
        $pdf = Pdf::loadView('pdf.repair_job_card', compact('repairJob'))->setPaper('a4');
        $filename = str_replace(['/', '\\'], '_', $repairJob->job_number) . '_card.pdf';
        return $pdf->download($filename);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'customer_id'             => ['required', 'exists:customers,id'],
            'device_type'             => ['required', 'string', 'max:100'],
            'brand'                   => ['nullable', 'string', 'max:100'],
            'model'                   => ['nullable', 'string', 'max:100'],
            'serial_number'           => ['nullable', 'string', 'max:100'],
            'reported_problem'        => ['required', 'string'],
            'accessories_received'    => ['nullable', 'string'],
            'physical_condition'      => ['nullable', 'string'],
            'date_received'           => ['required', 'date'],
            'assigned_technician_id'  => ['nullable', 'exists:users,id'],
            'estimated_completion_date' => ['nullable', 'date'],
            'repair_cost'             => ['nullable', 'numeric', 'min:0'],
            'labor_cost'              => ['nullable', 'numeric', 'min:0'],
            'status'                  => ['required', Rule::in([
                'received', 'under_diagnosis', 'awaiting_customer_approval',
                'awaiting_parts', 'in_progress', 'completed',
                'ready_for_collection', 'delivered', 'cancelled',
            ])],
            'diagnosis_notes'         => ['nullable', 'string'],
            'repair_notes'            => ['nullable', 'string'],
        ]);
    }
}