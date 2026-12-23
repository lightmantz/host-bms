<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'service_code', 'name', 'category', 'description',
        'standard_price', 'estimated_cost', 'status', 'notes',
    ];

    protected $casts = [
        'standard_price' => 'decimal:2',
        'estimated_cost' => 'decimal:2',
    ];
}