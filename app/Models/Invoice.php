<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'invoice_number', 'customer_id', 'invoice_type',
        'invoice_date', 'due_date', 'subtotal', 'discount',
        'tax', 'total', 'amount_paid', 'outstanding_balance',
        'status', 'notes', 'reference_type', 'reference_id',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'outstanding_balance' => 'decimal:2',
    ];

    public static function generateNumber(): string
    {
        $year = now()->format('Y');
        $last = static::withTrashed()
            ->where('invoice_number', 'like', "INV-{$year}-%")
            ->orderByDesc('id')
            ->first();

        if ($last && preg_match('/INV-\d{4}-(\d+)/', $last->invoice_number, $matches)) {
            $next = (int) $matches[1] + 1;
        } else {
            $next = 1;
        }

        return sprintf('INV-%s-%04d', $year, $next);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function allocations()
    {
        return $this->hasMany(PaymentAllocation::class);
    }

    public function reference()
    {
        return $this->morphTo();
    }

    public function updateTotals(): void
    {
        $this->subtotal = $this->items()->sum('total');
        $this->total = $this->subtotal - $this->discount + $this->tax;
        $paid = $this->allocations()->sum('allocated_amount');
        $this->amount_paid = $paid;
        $this->outstanding_balance = max(0, $this->total - $paid);

        if ($this->status !== 'draft' && $this->status !== 'cancelled') {
            if ($this->outstanding_balance <= 0) {
                $this->status = 'paid';
            } elseif ($paid > 0) {
                $this->status = 'partially_paid';
            } elseif ($this->due_date && $this->due_date->isPast()) {
                $this->status = 'overdue';
            } else {
                $this->status = 'unpaid';
            }
        }

        $this->save();
    }
}