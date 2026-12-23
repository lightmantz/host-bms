<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepairJob extends Model
{
    protected $fillable = [
        'job_number', 'customer_id', 'device_type', 'brand', 'model',
        'serial_number', 'reported_problem', 'accessories_received',
        'physical_condition', 'date_received', 'assigned_technician_id',
        'estimated_completion_date', 'repair_cost', 'status',
        'diagnosis_notes', 'repair_notes', 'labor_cost', 'parts_cost',
        'delivered_at',
    ];

    protected $casts = [
        'date_received' => 'date',
        'estimated_completion_date' => 'date',
        'repair_cost' => 'decimal:2',
        'labor_cost' => 'decimal:2',
        'parts_cost' => 'decimal:2',
        'delivered_at' => 'datetime',
    ];

    public static function generateNumber(): string
    {
        $year = now()->format('Y');
        $last = static::where('job_number', 'like', "JOB-{$year}-%")
            ->orderByDesc('id')->first();

        $next = 1;
        if ($last && preg_match('/JOB-\d{4}-(\d+)/', $last->job_number, $m)) {
            $next = (int) $m[1] + 1;
        }
        return sprintf('JOB-%s-%04d', $year, $next);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'assigned_technician_id');
    }

    public function parts()
    {
        return $this->hasMany(RepairJobPart::class);
    }
}