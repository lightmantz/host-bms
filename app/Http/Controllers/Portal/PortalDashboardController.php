<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PortalDashboardController extends Controller
{
    private function customer(): \App\Models\Customer
    {
        return Auth::guard('portal')->user();
    }

    public function index()
    {
        $c = $this->customer();

        $subs       = $c->subscriptions()->with(['package', 'domain'])
            ->whereIn('status', ['active', 'expiring_soon', 'expired'])->get();
        $domains    = $c->domains()->whereNotIn('status', ['cancelled'])->get();
        $invoices   = $c->invoices()->latest()->limit(5)->get();
        $outstanding = $c->invoices()
            ->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
            ->sum('outstanding_balance');

        return view('portal.dashboard', compact('c', 'subs', 'domains', 'invoices', 'outstanding'));
    }

    public function subscriptions()
    {
        $c    = $this->customer();
        $subs = $c->subscriptions()->with(['package', 'domain'])
            ->orderByDesc('expiry_date')->get();

        return view('portal.subscriptions', compact('subs'));
    }

    public function domains()
    {
        $c       = $this->customer();
        $domains = $c->domains()->orderBy('expiry_date')->get();

        return view('portal.domains', compact('domains'));
    }

    public function invoices()
    {
        $c        = $this->customer();
        $invoices = $c->invoices()->latest()->paginate(15);

        return view('portal.invoices', compact('invoices'));
    }

    public function invoicePdf(Invoice $invoice)
    {
        // Customer can only download their own invoices
        abort_unless($invoice->customer_id === $this->customer()->id, 403);

        $invoice->load(['customer', 'items']);
        $pdf = Pdf::loadView('pdf.invoice', compact('invoice'))->setPaper('a4');

        return $pdf->download(str_replace(['/', '\\'], '_', $invoice->invoice_number) . '.pdf');
    }

    public function payments()
    {
        $c        = $this->customer();
        $payments = $c->payments()->with('receipt')->latest()->paginate(15);

        return view('portal.payments', compact('payments'));
    }

    public function profile()
    {
        $c = $this->customer();
        return view('portal.profile', compact('c'));
    }
}