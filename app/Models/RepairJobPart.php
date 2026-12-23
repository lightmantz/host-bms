<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepairJobPart extends Model
{
    protected $fillable = [
        'repair_job_id', 'product_id', 'part_name',
        'quantity', 'unit_price', 'total',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function repairJob()
    {
        return $this->belongsTo(RepairJob::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}