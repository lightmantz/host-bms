<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Domain;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Project;
use App\Models\RepairJob;
use App\Models\Subscription;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function sales(Request $request)
    {
        [$from, $to] = $this->range($request);

        // Invoiced sales (revenue) grouped by customer
        $byCustomer = Invoice::select('customer_id', DB::raw('SUM(total) as total'), DB::raw('COUNT(*) as cnt'))
            ->whereBetween('invoice_date', [$from, $to])
            ->whereNotIn('status', ['cancelled', 'draft'])
            ->groupBy('customer_id')->with('customer')
            ->orderByDesc('total')->get();

        $byType = Invoice::select('invoice_type', DB::raw('SUM(total) as total'), DB::raw('COUNT(*) as cnt'))
            ->whereBetween('invoice_date', [$from, $to])
            ->whereNotIn('status', ['cancelled', 'draft'])
            ->groupBy('invoice_type')->get();

        $daily = Invoice::select(DB::raw('DATE(invoice_date) as day'), DB::raw('SUM(total) as total'))
            ->whereBetween('invoice_date', [$from, $to])
            ->whereNotIn('status', ['cancelled', 'draft'])
            ->groupBy('day')->orderBy('day')->get();

        $summary = [
            'invoiced'  => (clone Invoice::whereBetween('invoice_date', [$from, $to])->whereNotIn('status', ['cancelled', 'draft']))->sum('total'),
            'collected' => Payment::whereBetween('payment_date', [$from, $to])->where('reversed', false)->sum('amount'),
            'count'     => Invoice::whereBetween('invoice_date', [$from, $to])->whereNotIn('status', ['cancelled', 'draft'])->count(),
        ];

        return view('reports.sales', compact('from', 'to', 'byCustomer', 'byType', 'daily', 'summary'));
    }

    public function hosting(Request $request)
    {
        [$from, $to] = $this->range($request);

        $active    = Subscription::where('status', 'active')->count();
        $expiring  = Subscription::where('status', 'expiring_soon')->count();
        $expired   = Subscription::where('status', 'expired')->count();
        $suspended = Subscription::where('status', 'suspended')->count();

        $byPackage = Subscription::select('hosting_package_id', DB::raw('COUNT(*) as cnt'), DB::raw('SUM(agreed_price) as revenue'))
            ->whereIn('status', ['active', 'expiring_soon'])
            ->groupBy('hosting_package_id')->with('package')->get();

        $renewals = \App\Models\SubscriptionRenewal::whereBetween('renewal_date', [$from, $to])
            ->with('subscription.customer')->orderByDesc('renewal_date')->get();

        return view('reports.hosting', compact('from', 'to', 'active', 'expiring', 'expired', 'suspended', 'byPackage', 'renewals'));
    }

    public function domains(Request $request)
    {
        [$from, $to] = $this->range($request);

        $byExtension = Domain::select('extension', DB::raw('COUNT(*) as cnt'), DB::raw('SUM(selling_price) as revenue'))
            ->groupBy('extension')->orderByDesc('cnt')->get();

        $byStatus = Domain::select('status', DB::raw('COUNT(*) as cnt'))->groupBy('status')->get();

        $expiring = Domain::whereBetween('expiry_date', [now(), now()->addDays(30)])
            ->whereNotIn('status', ['cancelled', 'suspended'])->with('customer')->get();

        $expired = Domain::whereDate('expiry_date', '<', now())
            ->whereNotIn('status', ['cancelled', 'suspended'])->with('customer')->get();

        $renewals = \App\Models\DomainRenewal::whereBetween('renewal_date', [$from, $to])
            ->with('domain.customer')->orderByDesc('renewal_date')->get();

        return view('reports.domains', compact('from', 'to', 'byExtension', 'byStatus', 'expiring', 'expired', 'renewals'));
    }

    public function financial(Request $request)
    {
        [$from, $to] = $this->range($request);

        $income      = Payment::whereBetween('payment_date', [$from, $to])->where('reversed', false)->sum('amount');
        $expenses    = Expense::whereBetween('expense_date', [$from, $to])->sum('amount');
        $invoiced    = Invoice::whereBetween('invoice_date', [$from, $to])->whereNotIn('status', ['cancelled', 'draft'])->sum('total');
        $outstanding = Invoice::whereIn('status', ['unpaid', 'partially_paid', 'overdue'])->sum('outstanding_balance');
        $overdue     = Invoice::where('status', 'overdue')
            ->orWhere(fn($q) => $q->whereIn('status', ['unpaid', 'partially_paid'])
                ->whereDate('due_date', '<', now()))->sum('outstanding_balance');

        $expenseByCat = Expense::select('expense_category_id', DB::raw('SUM(amount) as total'))
            ->whereBetween('expense_date', [$from, $to])
            ->groupBy('expense_category_id')->with('category')->orderByDesc('total')->get();

        $incomeByMethod = Payment::select('method', DB::raw('SUM(amount) as total'))
            ->whereBetween('payment_date', [$from, $to])->where('reversed', false)
            ->groupBy('method')->get();

        $profit = $income - $expenses;

        return view('reports.financial', compact(
            'from', 'to', 'income', 'expenses', 'invoiced', 'outstanding',
            'overdue', 'expenseByCat', 'incomeByMethod', 'profit'
        ));
    }

    public function inventory(Request $request)
    {
        $products = Product::with(['category', 'supplier'])
            ->orderBy('name')->get();

        $movements = \App\Models\StockMovement::with(['product', 'user'])
            ->whereBetween('created_at', [$request->get('from', now()->startOfMonth()->toDateString()) . ' 00:00:00',
                                        $request->get('to', now()->toDateString()) . ' 23:59:59'])
            ->orderByDesc('created_at')->limit(100)->get();

        $lowStock = Product::whereColumn('quantity_in_stock', '<=', 'reorder_level')
            ->where('status', 'active')->with('category')->get();

        $summary = [
            'count'        => $products->count(),
            'total_stock'  => $products->sum('quantity_in_stock'),
            'stock_value'  => $products->sum(fn($p) => $p->quantity_in_stock * $p->purchase_price),
            'retail_value' => $products->sum(fn($p) => $p->quantity_in_stock * $p->selling_price),
        ];

        return view('reports.inventory', compact('products', 'movements', 'lowStock', 'summary'));
    }

    public function operations(Request $request)
    {
        [$from, $to] = $this->range($request);

        $jobsByStatus = RepairJob::select('status', DB::raw('COUNT(*) as cnt'))->groupBy('status')->get();
        $jobsTotal    = RepairJob::whereBetween('date_received', [$from, $to])->count();
        $jobsValue    = RepairJob::whereBetween('date_received', [$from, $to])->sum('repair_cost');

        $projectsByStatus = Project::select('status', DB::raw('COUNT(*) as cnt'))->groupBy('status')->get();
        $projectsActive   = Project::whereNotIn('status', ['completed', 'delivered', 'cancelled'])->count();

        $techWorkload = RepairJob::select('assigned_technician_id', DB::raw('COUNT(*) as cnt'), DB::raw('SUM(repair_cost) as revenue'))
            ->whereNotIn('status', ['cancelled'])
            ->groupBy('assigned_technician_id')->with('technician')->get();

        return view('reports.operations', compact(
            'from', 'to', 'jobsByStatus', 'jobsTotal', 'jobsValue',
            'projectsByStatus', 'projectsActive', 'techWorkload'
        ));
    }

    /**
     * Export any report as CSV or PDF
     */
    public function export(Request $request, string $type, string $format)
    {
        [$from, $to] = $this->range($request);

        $data = match ($type) {
            'financial' => [
                'headers' => ['Metric', 'Value (TZS)'],
                'rows'    => [
                    ['Invoiced Sales',      Invoice::whereBetween('invoice_date', [$from, $to])->whereNotIn('status', ['cancelled', 'draft'])->sum('total')],
                    ['Cash Collected',      Payment::whereBetween('payment_date', [$from, $to])->where('reversed', false)->sum('amount')],
                    ['Expenses',            Expense::whereBetween('expense_date', [$from, $to])->sum('amount')],
                    ['Outstanding',         Invoice::whereIn('status', ['unpaid', 'partially_paid', 'overdue'])->sum('outstanding_balance')],
                ],
            ],
            'sales' => [
                'headers' => ['Invoice', 'Customer', 'Type', 'Date', 'Total', 'Status'],
                'rows'    => Invoice::with('customer')->whereBetween('invoice_date', [$from, $to])
                    ->whereNotIn('status', ['draft', 'cancelled'])->get()
                    ->map(fn($i) => [$i->invoice_number, $i->customer->name, $i->invoice_type,
                        $i->invoice_date->format('d/m/Y'), $i->total, $i->status])->toArray(),
            ],
            'hosting' => [
                'headers' => ['Reference', 'Customer', 'Package', 'Expiry', 'Price', 'Status'],
                'rows'    => Subscription::with(['customer', 'package'])->get()
                    ->map(fn($s) => [$s->reference, $s->customer->name, $s->package?->name,
                        $s->expiry_date?->format('d/m/Y'), $s->agreed_price, $s->status])->toArray(),
            ],
            'domains' => [
                'headers' => ['Domain', 'Customer', 'Registrar', 'Expiry', 'Status'],
                'rows'    => Domain::with('customer')->get()
                    ->map(fn($d) => [$d->full_name, $d->customer->name, $d->registrar,
                        $d->expiry_date?->format('d/m/Y'), $d->status])->toArray(),
            ],
            'inventory' => [
                'headers' => ['SKU', 'Name', 'Stock', 'Reorder', 'Purchase', 'Selling', 'Status'],
                'rows'    => Product::all()
                    ->map(fn($p) => [$p->sku, $p->name, $p->quantity_in_stock, $p->reorder_level,
                        $p->purchase_price, $p->selling_price, $p->status])->toArray(),
            ],
            'operations' => [
                'headers' => ['Job', 'Customer', 'Device', 'Status', 'Cost', 'Received'],
                'rows'    => RepairJob::with('customer')->get()
                    ->map(fn($j) => [$j->job_number, $j->customer->name, $j->device_type,
                        $j->status, $j->repair_cost, $j->date_received->format('d/m/Y')])->toArray(),
            ],
            default => ['headers' => ['No data'], 'rows' => []],
        };

        if ($format === 'csv') {
            $filename = "report_{$type}_" . now()->format('Ymd_His') . ".csv";
            return response()->streamDownload(function () use ($data) {
                $out = fopen('php://output', 'w');
                fputcsv($out, $data['headers']);
                foreach ($data['rows'] as $row) fputcsv($out, $row);
                fclose($out);
            }, $filename, ['Content-Type' => 'text/csv']);
        }

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('pdf.report_table', [
                'title'   => ucfirst($type) . ' Report',
                'headers' => $data['headers'],
                'rows'    => $data['rows'],
                'from'    => $from,
                'to'      => $to,
            ])->setPaper('a4', 'landscape');
            return $pdf->download("report_{$type}_" . now()->format('Ymd_His') . '.pdf');
        }

        abort(404);
    }

    private function range(Request $request): array
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->toDateString());
        return [$from, $to];
    }
}