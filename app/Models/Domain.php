<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Domain extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'customer_id', 'extension', 'registrar',
        'registration_date', 'expiry_date', 'renewal_date',
        'registration_cost', 'selling_price', 'nameservers',
        'auto_renewal', 'status', 'notes',
    ];

    protected $casts = [
        'registration_date' => 'date',
        'expiry_date'       => 'date',
        'renewal_date'      => 'date',
        'registration_cost' => 'decimal:2',
        'selling_price'     => 'decimal:2',
        'auto_renewal'      => 'boolean',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function renewals()
    {
        return $this->hasMany(DomainRenewal::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->name . $this->extension;
    }

    /** Auto-compute status based on expiry. Never touches cancelled/suspended. */
    public function refreshStatus(): void
    {
        if (in_array($this->status, ['cancelled', 'suspended', 'pending_registration', 'pending_renewal'])) {
            return;
        }
        if (! $this->expiry_date) {
            return;
        }

        $days = now()->startOfDay()->diffInDays($this->expiry_date->startOfDay(), false);

        if ($days < 0) {
            $this->status = 'expired';
        } elseif ($days <= 30) {
            $this->status = 'expiring_soon';
        } else {
            $this->status = 'active';
        }
        $this->saveQuietly();
    }

    public function daysUntilExpiry(): ?int
    {
        if (! $this->expiry_date) return null;
        return (int) now()->startOfDay()->diffInDays($this->expiry_date->startOfDay(), false);
    }

    public function scopeExpiring($query, int $days = 30)
    {
        return $query->where('status', 'active')
            ->whereBetween('expiry_date', [now(), now()->addDays($days)]);
    }

    public function scopeExpired($query)
    {
        return $query->whereDate('expiry_date', '<', now())
            ->whereNotIn('status', ['cancelled', 'suspended']);
    }
}