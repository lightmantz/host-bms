<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionRenewal extends Model
{
    protected $fillable = [
        'subscription_id', 'renewal_date', 'new_expiry_date',
        'amount', 'invoice_id', 'notes',
    ];

    protected $casts = [
        'renewal_date' => 'date',
        'new_expiry_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }
}