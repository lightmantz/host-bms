<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with(['category', 'recorder']);

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('reference', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")
                ->orWhere('supplier_payee', 'like', "%{$q}%"));
        }
        if ($cat = $request->integer('category_id')) {
            $query->where('expense_category_id', $cat);
        }
        if ($from = $request->string('from')->toString()) {
            $query->whereDate('expense_date', '>=', $from);
        }
        if ($to = $request->string('to')->toString()) {
            $query->whereDate('expense_date', '<=', $to);
        }
        if ($method = $request->string('payment_method')->toString()) {
            $query->where('payment_method', $method);
        }

        $expenses = $query->orderByDesc('expense_date')->orderByDesc('id')
            ->paginate(15)->withQueryString();

        $categories = ExpenseCategory::orderBy('name')->get();

        $summary = [
            'total'     => Expense::sum('amount'),
            'this_month'=> Expense::whereMonth('expense_date', now()->month)
                                ->whereYear('expense_date', now()->year)->sum('amount'),
            'pending'   => Expense::where('approval_status', 'pending')->count(),
            'count'     => Expense::count(),
        ];

        return view('expenses.index', compact('expenses', 'categories', 'summary'));
    }

    public function create()
    {
        return view('expenses.create', [
            'expense'    => new Expense([
                'expense_date'    => now(),
                'payment_method'  => 'cash',
                'approval_status' => 'approved',
            ]),
            'categories' => ExpenseCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['reference'] = Expense::generateReference();
        $data['recorded_by'] = auth()->id();

        // Default approval status: Super Admin / Admin = approved, else pending
        if (! $request->filled('approval_status')) {
            $data['approval_status'] = auth()->user()->hasAnyRole(['Super Admin', 'Admin']) ? 'approved' : 'pending';
        }

        $expense = Expense::create($data);

        if ($request->hasFile('receipt')) {
            $this->storeReceipt($request, $expense);
        }

        return redirect()->route('expenses.show', $expense)
            ->with('success', "Expense {$expense->reference} recorded.");
    }

    public function show(Expense $expense)
    {
        $expense->load(['category', 'recorder', 'approver']);
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', [
            'expense'    => $expense,
            'categories' => ExpenseCategory::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Expense $expense)
    {
        $data = $this->validated($request);
        $expense->update($data);

        if ($request->hasFile('receipt')) {
            // Remove old receipt if any
            if ($expense->receipt_path) {
                Storage::disk('public')->delete($expense->receipt_path);
            }
            $this->storeReceipt($request, $expense);
        }

        return redirect()->route('expenses.show', $expense)->with('success', 'Expense updated.');
    }

    public function destroy(Expense $expense)
    {
        if ($expense->receipt_path) {
            Storage::disk('public')->delete($expense->receipt_path);
        }
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Expense deleted.');
    }

    public function approve(Expense $expense)
    {
        $expense->update([
            'approval_status' => 'approved',
            'approved_by'     => auth()->id(),
            'approved_at'     => now(),
        ]);
        return back()->with('success', 'Expense approved.');
    }

    public function reject(Expense $expense)
    {
        $expense->update([
            'approval_status' => 'rejected',
            'approved_by'     => auth()->id(),
            'approved_at'     => now(),
        ]);
        return back()->with('success', 'Expense rejected.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'expense_category_id' => ['required', 'exists:expense_categories,id'],
            'description'         => ['required', 'string', 'max:255'],
            'amount'              => ['required', 'numeric', 'min:0.01'],
            'expense_date'        => ['required', 'date'],
            'payment_method'      => ['required', Rule::in([
                'mpesa', 'airtel_money', 'tigo_pesa', 'halopesa',
                'bank_transfer', 'cash', 'other',
            ])],
            'supplier_payee'      => ['nullable', 'string', 'max:255'],
            'reference_number'    => ['nullable', 'string', 'max:255'],
            'approval_status'     => ['nullable', Rule::in(['pending', 'approved', 'rejected'])],
            'receipt'             => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);
    }

    private function storeReceipt(Request $request, Expense $expense): void
    {
        $path = $request->file('receipt')->store('expense-receipts', 'public');
        $expense->update(['receipt_path' => $path]);
    }
}