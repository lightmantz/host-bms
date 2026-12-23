<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'payment_reference', 'customer_id', 'payment_date', 'amount',
        'method', 'transaction_reference', 'receiving_account',
        'recorded_by', 'notes', 'reversed', 'reversed_at',
        'reversed_by', 'reversal_reason',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
        'reversed' => 'boolean',
        'reversed_at' => 'datetime',
    ];

    public static function generateReference(): string
    {
        $year = now()->format('Y');
        $last = static::where('payment_reference', 'like', "PAY-{$year}-%")
            ->orderByDesc('id')->first();

        $next = 1;
        if ($last && preg_match('/PAY-\d{4}-(\d+)/', $last->payment_reference, $m)) {
            $next = (int) $m[1] + 1;
        }
        return sprintf('PAY-%s-%04d', $year, $next);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function allocations()
    {
        return $this->hasMany(PaymentAllocation::class);
    }

    public function receipt()
    {
        return $this->hasOne(Receipt::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}