<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\Receipt;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['customer', 'allocations.invoice']);

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('payment_reference', 'like', "%{$q}%")
                ->orWhere('transaction_reference', 'like', "%{$q}%")
                ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$q}%")));
        }
        if ($method = $request->string('method')->toString()) {
            $query->where('method', $method);
        }
        if ($request->boolean('reversed_only')) {
            $query->where('reversed', true);
        }

        $payments = $query->orderByDesc('payment_date')->orderByDesc('id')
            ->paginate(15)->withQueryString();

        $customers = Customer::orderBy('name')->get(['id', 'name', 'reference']);

        $summary = [
            'total'     => Payment::where('reversed', false)->sum('amount'),
            'count'     => Payment::where('reversed', false)->count(),
            'reversed'  => Payment::where('reversed', true)->count(),
            'allocated' => PaymentAllocation::sum('allocated_amount'),
        ];

        return view('payments.index', compact('payments', 'customers', 'summary'));
    }

    public function create(Request $request)
    {
        $customerId = $request->integer('customer_id') ?: null;
        $invoiceId  = $request->integer('invoice_id') ?: null;

        $openInvoices = $customerId
            ? Invoice::where('customer_id', $customerId)
                ->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
                ->orderBy('due_date')->get()
            : collect();

        return view('payments.create', [
            'payment' => new Payment([
                'payment_date' => now(),
                'customer_id'  => $customerId,
            ]),
            'customers'    => Customer::where('status', 'active')->orderBy('name')->get(['id', 'name', 'reference']),
            'openInvoices' => $openInvoices,
            'preselectInvoice' => $invoiceId,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        try {
            $payment = DB::transaction(function () use ($data, $request) {
                $payment = Payment::create([
                    'payment_reference'     => Payment::generateReference(),
                    'customer_id'           => $data['customer_id'],
                    'payment_date'          => $data['payment_date'],
                    'amount'                => $data['amount'],
                    'method'                => $data['method'],
                    'transaction_reference' => $data['transaction_reference'] ?? null,
                    'receiving_account'     => $data['receiving_account'] ?? null,
                    'recorded_by'           => auth()->id(),
                    'notes'                 => $data['notes'] ?? null,
                ]);

                $remaining = (float) $data['amount'];
                $allocations = $request->input('allocations', []);

                foreach ($allocations as $alloc) {
                    if (empty($alloc['invoice_id']) || empty($alloc['amount'])) continue;
                    $invoice = Invoice::lockForUpdate()->find($alloc['invoice_id']);
                    if (! $invoice) continue;
                    $amount = min((float) $alloc['amount'], (float) $invoice->outstanding_balance);
                    if ($amount <= 0) continue;

                    PaymentAllocation::create([
                        'payment_id'        => $payment->id,
                        'invoice_id'        => $invoice->id,
                        'allocated_amount'  => $amount,
                    ]);

                    $invoice->refresh()->updateTotals();
                    $remaining -= $amount;
                }

                // Create receipt
                Receipt::create([
                    'receipt_number' => Receipt::generateNumber(),
                    'payment_id'     => $payment->id,
                    'receipt_date'   => $payment->payment_date,
                    'amount'         => $payment->amount,
                ]);

                return $payment;
            });

            return redirect()->route('payments.show', $payment)
                ->with('success', "Payment {$payment->payment_reference} recorded. Receipt generated.");
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }

    public function show(Payment $payment)
    {
        $payment->load(['customer', 'allocations.invoice', 'receipt', 'recorder']);
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        if ($payment->reversed) {
            return back()->with('error', 'Reversed payments cannot be edited.');
        }
        $payment->load(['allocations.invoice']);
        $openInvoices = Invoice::where('customer_id', $payment->customer_id)
            ->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
            ->orderBy('due_date')->get();

        return view('payments.edit', [
            'payment'      => $payment,
            'customers'    => Customer::orderBy('name')->get(['id', 'name', 'reference']),
            'openInvoices' => $openInvoices,
        ]);
    }

    public function update(Request $request, Payment $payment)
    {
        if ($payment->reversed) {
            return back()->with('error', 'Reversed payments cannot be edited.');
        }

        $data = $this->validated($request);

        DB::transaction(function () use ($data, $request, $payment) {
            // Reverse existing allocations, then re-allocate
            $invoiceIds = $payment->allocations()->pluck('invoice_id')->unique();
            $payment->allocations()->delete();
            foreach ($invoiceIds as $iid) {
                Invoice::find($iid)?->updateTotals();
            }

            $payment->update([
                'customer_id'           => $data['customer_id'],
                'payment_date'          => $data['payment_date'],
                'amount'                => $data['amount'],
                'method'                => $data['method'],
                'transaction_reference' => $data['transaction_reference'] ?? null,
                'receiving_account'     => $data['receiving_account'] ?? null,
                'notes'                 => $data['notes'] ?? null,
            ]);

            foreach ($request->input('allocations', []) as $alloc) {
                if (empty($alloc['invoice_id']) || empty($alloc['amount'])) continue;
                $invoice = Invoice::find($alloc['invoice_id']);
                if (! $invoice) continue;
                $amount = min((float) $alloc['amount'], (float) $invoice->outstanding_balance);
                if ($amount <= 0) continue;
                PaymentAllocation::create([
                    'payment_id'        => $payment->id,
                    'invoice_id'        => $invoice->id,
                    'allocated_amount'  => $amount,
                ]);
                $invoice->refresh()->updateTotals();
            }
        });

        return redirect()->route('payments.show', $payment)->with('success', 'Payment updated.');
    }

    public function destroy(Payment $payment)
    {
        return back()->with('error', 'Payments cannot be deleted. Use "Reverse" instead to preserve the audit trail.');
    }

    public function reverse(Request $request, Payment $payment)
    {
        if ($payment->reversed) {
            return back()->with('error', 'Already reversed.');
        }
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        DB::transaction(function () use ($payment, $data) {
            $invoiceIds = $payment->allocations()->pluck('invoice_id')->unique();
            $payment->allocations()->delete();

            $payment->update([
                'reversed'        => true,
                'reversed_at'     => now(),
                'reversed_by'     => auth()->id(),
                'reversal_reason' => $data['reason'],
            ]);

            foreach ($invoiceIds as $iid) {
                Invoice::find($iid)?->updateTotals();
            }
        });

        return back()->with('success', 'Payment reversed. Invoices recalculated.');
    }

    public function receiptPdf(Payment $payment)
    {
        $payment->load(['customer', 'allocations.invoice', 'receipt']);
        if (! $payment->receipt) {
            return back()->with('error', 'No receipt found for this payment.');
        }
        $pdf = Pdf::loadView('pdf.receipt', compact('payment'))->setPaper('a4');
        $filename = str_replace(['/', '\\'], '_', $payment->receipt->receipt_number) . '.pdf';
        return $pdf->download($filename);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'customer_id'           => ['required', 'exists:customers,id'],
            'payment_date'          => ['required', 'date'],
            'amount'                => ['required', 'numeric', 'min:0.01'],
            'method'                => ['required', Rule::in([
                'mpesa', 'airtel_money', 'tigo_pesa', 'halopesa',
                'bank_transfer', 'cash', 'other',
            ])],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
            'receiving_account'     => ['nullable', 'string', 'max:255'],
            'notes'                 => ['nullable', 'string'],
            'allocations'           => ['nullable', 'array'],
            'allocations.*.invoice_id' => ['nullable', 'exists:invoices,id'],
            'allocations.*.amount'     => ['nullable', 'numeric', 'min:0'],
        ]);
    }
}