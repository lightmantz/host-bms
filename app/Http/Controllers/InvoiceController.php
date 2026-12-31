<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Domain;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Setting;
use App\Models\Subscription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('customer');

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('invoice_number', 'like', "%{$q}%")
                ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$q}%")));
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }
        if ($type = $request->string('invoice_type')->toString()) {
            $query->where('invoice_type', $type);
        }
        if ($cid = $request->integer('customer_id')) {
            $query->where('customer_id', $cid);
        }

        $invoices = $query->orderByDesc('invoice_date')->orderByDesc('id')
            ->paginate(15)->withQueryString();

        $customers = Customer::orderBy('name')->get(['id', 'name', 'reference']);

        $summary = [
            'unpaid'  => Invoice::whereIn('status', ['unpaid', 'partially_paid'])->count(),
            'overdue' => Invoice::where('status', 'overdue')
                ->orWhere(fn($q) => $q->whereIn('status', ['unpaid', 'partially_paid'])
                    ->whereDate('due_date', '<', now()))->count(),
            'outstanding' => Invoice::whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
                ->sum('outstanding_balance'),
        ];

        return view('invoices.index', compact('invoices', 'customers', 'summary'));
    }

    public function create(Request $request)
    {
        $customerId = $request->integer('customer_id') ?: null;
        $prefill    = null;

        // Prefill from subscription
        if ($subId = $request->integer('subscription_id')) {
            $sub = Subscription::with('customer', 'package', 'domain')->find($subId);
            if ($sub) {
                $prefill = [
                    'customer_id'  => $sub->customer_id,
                    'invoice_type' => 'hosting_renewal',
                    'items'        => [[
                        'description' => "Hosting — {$sub->package?->name} ({$sub->reference})",
                        'quantity'    => 1,
                        'unit_price'  => (float) $sub->agreed_price,
                        'discount'    => 0,
                    ]],
                    'notes'        => "Renewal for subscription {$sub->reference}",
                ];
            }
        }

        // Prefill from domain
        if ($domId = $request->integer('domain_id')) {
            $dom = Domain::with('customer')->find($domId);
            if ($dom) {
                $prefill = [
                    'customer_id'  => $dom->customer_id,
                    'invoice_type' => 'domain_renewal',
                    'items'        => [[
                        'description' => "Domain renewal — {$dom->full_name}",
                        'quantity'    => 1,
                        'unit_price'  => (float) $dom->selling_price,
                        'discount'    => 0,
                    ]],
                    'notes'        => "Renewal for {$dom->full_name}",
                ];
            }
        }

        return view('invoices.create', [
            'invoice' => new Invoice([
                'invoice_date' => now(),
                'due_date'     => now()->addDays((int) Setting::get('payment_terms_days', 7)),
                'status'       => 'draft',
                'invoice_type' => $request->string('type', 'general_service')->toString(),
                'customer_id'  => $customerId ?? ($prefill['customer_id'] ?? null),
            ]),
            'customers' => Customer::where('status', 'active')->orderBy('name')->get(['id', 'name', 'reference']),
            'prefill'   => $prefill,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $invoice = DB::transaction(function () use ($data, $request) {
            $invoice = Invoice::create([
                'invoice_number'      => Invoice::generateNumber(),
                'customer_id'         => $data['customer_id'],
                'invoice_type'        => $data['invoice_type'],
                'invoice_date'        => $data['invoice_date'],
                'due_date'            => $data['due_date'],
                'subtotal'            => 0,
                'discount'            => $data['discount'] ?? 0,
                'tax'                 => $data['tax'] ?? 0,
                'total'               => 0,
                'amount_paid'         => 0,
                'outstanding_balance' => 0,
                'status'              => $data['status'] ?? 'draft',
                'notes'               => $data['notes'] ?? null,
            ]);

            foreach ($request->input('items', []) as $row) {
                if (empty($row['description'])) continue;
                $qty   = (float) ($row['quantity'] ?? 1);
                $price = (float) ($row['unit_price'] ?? 0);
                $disc  = (float) ($row['discount'] ?? 0);

                InvoiceItem::create([
                    'invoice_id'  => $invoice->id,
                    'description' => $row['description'],
                    'quantity'    => $qty,
                    'unit_price'  => $price,
                    'discount'    => $disc,
                    'total'       => max(0, ($qty * $price) - $disc),
                ]);
            }

            $invoice->updateTotals();

            return $invoice;
        });

        return redirect()->route('invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} created.");
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['customer', 'items', 'allocations.payment']);
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        if (! in_array($invoice->status, ['draft'])) {
            return redirect()->route('invoices.show', $invoice)
                ->with('error', 'Only draft invoices can be edited. Use a credit note or cancel + reissue for corrections.');
        }

        $invoice->load('items');

        return view('invoices.edit', [
            'invoice'   => $invoice,
            'customers' => Customer::where('status', 'active')->orderBy('name')->get(['id', 'name', 'reference']),
        ]);
    }

    public function update(Request $request, Invoice $invoice)
    {
        if ($invoice->status !== 'draft') {
            return back()->with('error', 'Only draft invoices can be edited.');
        }

        $data = $this->validated($request);

        DB::transaction(function () use ($data, $request, $invoice) {
            $invoice->update([
                'customer_id'  => $data['customer_id'],
                'invoice_type' => $data['invoice_type'],
                'invoice_date' => $data['invoice_date'],
                'due_date'     => $data['due_date'],
                'discount'     => $data['discount'] ?? 0,
                'tax'          => $data['tax'] ?? 0,
                'status'       => $data['status'] ?? 'draft',
                'notes'        => $data['notes'] ?? null,
            ]);

            $invoice->items()->delete();
            foreach ($request->input('items', []) as $row) {
                if (empty($row['description'])) continue;
                $qty   = (float) ($row['quantity'] ?? 1);
                $price = (float) ($row['unit_price'] ?? 0);
                $disc  = (float) ($row['discount'] ?? 0);
                InvoiceItem::create([
                    'invoice_id'  => $invoice->id,
                    'description' => $row['description'],
                    'quantity'    => $qty,
                    'unit_price'  => $price,
                    'discount'    => $disc,
                    'total'       => max(0, ($qty * $price) - $disc),
                ]);
            }
            $invoice->refresh()->updateTotals();
        });

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice)
    {
        if (! in_array($invoice->status, ['draft', 'cancelled'])) {
            return back()->with('error', 'Cannot delete an issued invoice. Cancel it instead.');
        }
        $invoice->items()->delete();
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted.');
    }

    public function issue(Invoice $invoice)
    {
        if ($invoice->status !== 'draft') {
            return back()->with('error', 'Invoice is already issued.');
        }
        $invoice->update(['status' => 'unpaid']);
        $invoice->updateTotals();
        return back()->with('success', "Invoice {$invoice->invoice_number} issued.");
    }

    public function cancel(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return back()->with('error', 'Cannot cancel a paid invoice. Issue a credit note instead.');
        }
        $invoice->update(['status' => 'cancelled']);
        return back()->with('success', 'Invoice cancelled.');
    }

    public function pdf(Invoice $invoice)
    {
        $invoice->load(['customer', 'items']);
        $pdf = Pdf::loadView('pdf.invoice', compact('invoice'))->setPaper('a4');
        $filename = str_replace(['/', '\\'], '_', $invoice->invoice_number) . '.pdf';
        return $pdf->download($filename);
    }

    public function email(Invoice $invoice)
    {
        $invoice->load(['customer', 'items']);
        if (! $invoice->customer?->email) {
            return back()->with('error', 'Customer has no email address.');
        }

        $subject = "Invoice {$invoice->invoice_number} from " . Setting::get('business_name', config('app.name'));
        $body    = view('emails.invoice', compact('invoice'))->render();
        $pdf     = Pdf::loadView('pdf.invoice', compact('invoice'))->setPaper('a4')->output();

        try {
            Mail::html($body, function ($msg) use ($invoice, $subject, $pdf) {
                $msg->to($invoice->customer->email)
                    ->subject($subject)
                    ->attachData($pdf, $invoice->invoice_number . '.pdf', ['mime' => 'application/pdf']);
            });
            return back()->with('success', 'Invoice emailed to ' . $invoice->customer->email);
        } catch (\Throwable $e) {
            return back()->with('error', 'Email failed: ' . $e->getMessage());
        }
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'customer_id'  => ['required', 'exists:customers,id'],
            'invoice_type' => ['required', Rule::in([
                'hosting_subscription', 'domain_registration', 'domain_renewal',
                'hosting_renewal', 'computer_repair', 'product_sale',
                'website_development', 'general_service',
            ])],
            'invoice_date' => ['required', 'date'],
            'due_date'     => ['required', 'date', 'after_or_equal:invoice_date'],
            'discount'     => ['nullable', 'numeric', 'min:0'],
            'tax'          => ['nullable', 'numeric', 'min:0'],
            'status'       => ['nullable', Rule::in(['draft', 'unpaid'])],
            'notes'        => ['nullable', 'string'],
            'items'        => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity'    => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_price'  => ['required', 'numeric', 'min:0'],
            'items.*.discount'    => ['nullable', 'numeric', 'min:0'],
        ]);
    }
}