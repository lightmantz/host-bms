<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference', 'type', 'name', 'contact_person', 'email',
        'portal_password', 'portal_last_login_at', 'portal_enabled',
        'phone_primary', 'phone_alternative', 'address', 'city',
        'region', 'country', 'tin', 'notes', 'status',
    ];

    protected $hidden = ['portal_password'];

    protected $casts = [
        'portal_last_login_at' => 'datetime',
        'portal_enabled'       => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($customer) {
            if (empty($customer->reference)) {
                $last = static::withTrashed()->max('id') + 1;
                $customer->reference = 'CUS-' . str_pad($last, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    // The password column used by the portal auth guard
    public function getAuthPassword()
    {
        return $this->portal_password;
    }

    public function contacts()
    {
        return $this->hasMany(CustomerContact::class);
    }

    public function domains()
    {
        return $this->hasMany(Domain::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function repairJobs()
    {
        return $this->hasMany(RepairJob::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function communications()
    {
        return $this->hasMany(Communication::class);
    }
}