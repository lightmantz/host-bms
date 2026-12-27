<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Domain;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Subscription;
use App\Models\User;

class ExportController extends Controller
{
    public function customers()
    {
        $rows = Customer::orderBy('name')->get()->map(fn($c) => [
            $c->reference,
            $c->type,
            $c->name,
            $c->contact_person ?? '—',
            $c->email ?? '—',
            $c->phone_primary ?? '—',
            $c->phone_alternative ?? '—',
            $c->address ?? '—',
            $c->city ?? '—',
            $c->region ?? '—',
            $c->country ?? '—',
            $c->tin ?? '—',
            $c->status,
            $c->created_at->format('d/m/Y'),
        ]);

        return $this->csv('customers', [
            'Reference', 'Type', 'Name', 'Contact Person',
            'Email', 'Phone', 'Alt. Phone', 'Address',
            'City', 'Region', 'Country', 'TIN', 'Status', 'Joined',
        ], $rows);
    }

    public function users()
    {
        $rows = User::with('roles')->orderBy('name')->get()->map(fn($u) => [
            $u->id,
            $u->name,
            $u->email,
            $u->getRoleNames()->implode(', '),
            $u->is_active ? 'Yes' : 'No',
            $u->last_login_at?->format('d/m/Y H:i') ?? '—',
            $u->created_at->format('d/m/Y'),
        ]);

        return $this->csv('users', [
            '#', 'Name', 'Email', 'Roles', 'Active', 'Last Login', 'Joined',
        ], $rows);
    }

    public function domains()
    {
        $rows = Domain::with('customer')->orderBy('expiry_date')->get()->map(fn($d) => [
            $d->full_name,
            $d->customer?->name ?? '—',
            $d->customer?->reference ?? '—',
            $d->registrar ?? '—',
            $d->registration_date?->format('d/m/Y') ?? '—',
            $d->expiry_date?->format('d/m/Y') ?? '—',
            $d->daysUntilExpiry() ?? '—',
            number_format((float) $d->registration_cost, 2, '.', ''),
            number_format((float) $d->selling_price, 2, '.', ''),
            str_replace('_', ' ', $d->status),
            $d->auto_renewal ? 'Yes' : 'No',
        ]);

        return $this->csv('domains', [
            'Domain', 'Customer', 'Customer Ref', 'Registrar', 'Registered',
            'Expiry', 'Days Left', 'Cost (TZS)', 'Price (TZS)', 'Status', 'Auto-renewal',
        ], $rows);
    }

    public function subscriptions()
    {
        $rows = Subscription::with(['customer', 'package', 'domain'])
            ->orderBy('expiry_date')->get()->map(fn($s) => [
                $s->reference,
                $s->customer?->name ?? '—',
                $s->customer?->reference ?? '—',
                $s->package?->name ?? '—',
                $s->domain?->full_name ?? '—',
                $s->billing_cycle,
                $s->start_date?->format('d/m/Y') ?? '—',
                $s->expiry_date?->format('d/m/Y') ?? '—',
                $s->daysUntilExpiry() ?? '—',
                number_format((float) $s->agreed_price, 2, '.', ''),
                number_format((float) $s->discount, 2, '.', ''),
                number_format((float) $s->tax, 2, '.', ''),
                str_replace('_', ' ', $s->status),
            ]);

        return $this->csv('subscriptions', [
            'Reference', 'Customer', 'Customer Ref', 'Package', 'Domain',
            'Billing Cycle', 'Start', 'Expiry', 'Days Left',
            'Price (TZS)', 'Discount', 'Tax', 'Status',
        ], $rows);
    }

    public function payments()
    {
        $rows = Payment::with(['customer', 'receipt', 'recorder'])
            ->orderByDesc('payment_date')->get()->map(fn($p) => [
                $p->payment_reference,
                $p->customer?->name ?? '—',
                $p->customer?->reference ?? '—',
                $p->payment_date->format('d/m/Y'),
                number_format((float) $p->amount, 2, '.', ''),
                str_replace('_', ' ', $p->method),
                $p->transaction_reference ?? '—',
                $p->receiving_account ?? '—',
                $p->receipt?->receipt_number ?? '—',
                $p->reversed ? 'Yes' : 'No',
                $p->recorder?->name ?? '—',
            ]);

        return $this->csv('payments', [
            'Reference', 'Customer', 'Customer Ref', 'Date',
            'Amount (TZS)', 'Method', 'Txn Ref', 'Receiving Account',
            'Receipt #', 'Reversed', 'Recorded By',
        ], $rows);
    }

    public function inventory()
    {
        $rows = Product::with(['category', 'supplier'])
            ->orderBy('name')->get()->map(function ($p) {
                $stock = (int) $p->quantity_in_stock;
                return [
                    $p->sku,
                    $p->name,
                    $p->category?->name ?? '—',
                    $p->supplier?->name ?? '—',
                    number_format((float) $p->purchase_price, 2, '.', ''),
                    number_format((float) $p->selling_price, 2, '.', ''),
                    $stock,
                    $p->reorder_level,
                    $p->isLowStock() ? 'Yes' : 'No',
                    number_format($stock * (float) $p->purchase_price, 2, '.', ''),
                    number_format($stock * (float) $p->selling_price, 2, '.', ''),
                    $p->status,
                ];
            });

        return $this->csv('inventory', [
            'SKU', 'Name', 'Category', 'Supplier',
            'Purchase Price (TZS)', 'Selling Price (TZS)',
            'Stock', 'Reorder Level', 'Low Stock',
            'Stock Value (Cost)', 'Stock Value (Retail)', 'Status',
        ], $rows);
    }

    private function csv(string $baseName, array $headers, $rows)
    {
        $filename = $baseName . '-' . now()->format('Y-m-d_Hi') . '.csv';

        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}