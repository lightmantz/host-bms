<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $fillable = ['receipt_number', 'payment_id', 'receipt_date', 'amount'];

    protected $casts = [
        'receipt_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public static function generateNumber(): string
    {
        $year = now()->format('Y');
        $last = static::where('receipt_number', 'like', "RCP-{$year}-%")
            ->orderByDesc('id')->first();

        $next = 1;
        if ($last && preg_match('/RCP-\d{4}-(\d+)/', $last->receipt_number, $m)) {
            $next = (int) $m[1] + 1;
        }
        return sprintf('RCP-%s-%04d', $year, $next);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}