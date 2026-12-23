<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'project_reference', 'project_name', 'customer_id', 'description',
        'start_date', 'expected_completion_date', 'assigned_developer_id',
        'contract_amount', 'amount_paid', 'outstanding_balance', 'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'expected_completion_date' => 'date',
        'contract_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'outstanding_balance' => 'decimal:2',
    ];

    public static function generateReference(): string
    {
        $year = now()->format('Y');
        $last = static::where('project_reference', 'like', "PRJ-{$year}-%")
            ->orderByDesc('id')->first();

        $next = 1;
        if ($last && preg_match('/PRJ-\d{4}-(\d+)/', $last->project_reference, $m)) {
            $next = (int) $m[1] + 1;
        }
        return sprintf('PRJ-%s-%04d', $year, $next);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function developer()
    {
        return $this->belongsTo(User::class, 'assigned_developer_id');
    }

    public function milestones()
    {
        return $this->hasMany(ProjectMilestone::class);
    }

    public function tasks()
    {
        return $this->hasMany(ProjectTask::class);
    }
}