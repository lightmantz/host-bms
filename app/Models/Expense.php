<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
    'reference', 'expense_category_id', 'description', 'amount',
    'expense_date', 'payment_method', 'supplier_payee',
    'reference_number', 'receipt_path', 'recorded_by',
    'approval_status', 'approved_by', 'approved_at',

    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    public static function generateReference(): string
    {
        $year = now()->format('Y');
        $last = static::where('reference', 'like', "EXP-{$year}-%")
            ->orderByDesc('id')->first();

        $next = 1;
        if ($last && preg_match('/EXP-\d{4}-(\d+)/', $last->reference, $m)) {
            $next = (int) $m[1] + 1;
        }
        return sprintf('EXP-%s-%04d', $year, $next);
    }

    public function approver()
{
    return $this->belongsTo(User::class, 'approved_by');
}

    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}