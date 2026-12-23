<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Domain;
use App\Models\Subscription;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\RepairJob;
use App\Models\Project;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalCustomers'        => Customer::where('status', 'active')->count(),
            'activeSubscriptions'   => Subscription::where('status', 'active')->count(),
            'registeredDomains'     => Domain::where('status', 'active')->count(),
            'expiringSubscriptions' => Subscription::where('status', 'active')
                                        ->whereBetween('expiry_date', [now(), now()->addDays(30)])->count(),
            'expiredSubscriptions'  => Subscription::whereDate('expiry_date', '<', now())
                                        ->whereNotIn('status', ['cancelled', 'suspended'])->count(),
            'expiringDomains'       => Domain::where('status', 'active')
                                        ->whereBetween('expiry_date', [now(), now()->addDays(30)])->count(),
            'unpaidInvoices'        => Invoice::whereIn('status', ['unpaid', 'partially_paid'])->count(),
            'overdueInvoices'       => Invoice::where('status', 'overdue')
                                        ->orWhere(fn($q) => $q->whereIn('status', ['unpaid', 'partially_paid'])
                                            ->whereDate('due_date', '<', now()))->count(),
            'totalIncome'           => Payment::where('reversed', false)->sum('amount'),
            'totalExpenses'         => Expense::sum('amount'),
            'totalSales'            => Invoice::whereIn('status', ['paid', 'partially_paid'])->sum('total'),
            'outstandingBalance'    => Invoice::whereIn('status', ['unpaid', 'partially_paid', 'overdue'])->sum('outstanding_balance'),
            'pendingRepairs'        => RepairJob::whereNotIn('status', ['delivered', 'cancelled'])->count(),
            'activeProjects'        => Project::whereNotIn('status', ['completed', 'delivered', 'cancelled'])->count(),
            'lowStockProducts'      => Product::whereColumn('quantity_in_stock', '<=', 'reorder_level')
                                        ->where('status', 'active')->count(),
        ];

        // Monthly income/expense/profit — last 6 months
        $months = collect(range(5, 0))->map(fn($i) => now()->subMonths($i));

        $incomeByMonth  = Payment::where('reversed', false)
            ->where('payment_date', '>=', now()->subMonths(6)->startOfMonth())
            ->get()->groupBy(fn($p) => $p->payment_date->format('Y-m'))
            ->map(fn($g) => $g->sum('amount'));

        $expenseByMonth = Expense::where('expense_date', '>=', now()->subMonths(6)->startOfMonth())
            ->get()->groupBy(fn($e) => $e->expense_date->format('Y-m'))
            ->map(fn($g) => $g->sum('amount'));

        $data['chartLabels']    = $months->map(fn($m) => $m->format('M Y'))->values()->toArray();
        $data['chartIncome']    = $months->map(fn($m) => $incomeByMonth[$m->format('Y-m')] ?? 0)->values()->toArray();
        $data['chartExpenses']  = $months->map(fn($m) => $expenseByMonth[$m->format('Y-m')] ?? 0)->values()->toArray();
        $data['chartProfit']    = collect($data['chartIncome'])
            ->zip($data['chartExpenses'])
            ->map(fn($p) => $p[0] - $p[1])->toArray();

        // Hosting package distribution
        $data['packageLabels'] = Subscription::where('status', 'active')
            ->select('hosting_package_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('hosting_package_id')->with('package')
            ->get()->map(fn($s) => $s->package?->name ?? 'Unknown')->toArray();
        $data['packageCounts'] = Subscription::where('status', 'active')
            ->select('hosting_package_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('hosting_package_id')->pluck('cnt')->toArray();

        return view('dashboard', $data);
    }
}