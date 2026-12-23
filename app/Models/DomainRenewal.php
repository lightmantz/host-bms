<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DomainRenewal extends Model
{
    protected $fillable = [
        'domain_id', 'renewal_date', 'new_expiry_date',
        'cost', 'selling_price', 'invoice_id', 'notes',
    ];

    protected $casts = [
        'renewal_date' => 'date',
        'new_expiry_date' => 'date',
        'cost' => 'decimal:2',
        'selling_price' => 'decimal:2',
    ];

    public function domain()
    {
        return $this->belongsTo(Domain::class);
    }
}