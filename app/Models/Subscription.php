<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference', 'customer_id', 'hosting_package_id', 'domain_id',
        'hosting_provider', 'hosting_username', 'start_date', 'expiry_date',
        'billing_cycle', 'agreed_price', 'discount', 'tax', 'status',
        'technical_notes',
    ];

    protected $casts = [
        'start_date'   => 'date',
        'expiry_date'  => 'date',
        'agreed_price' => 'decimal:2',
        'discount'     => 'decimal:2',
        'tax'          => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($subscription) {
            if (empty($subscription->reference)) {
                $last = static::withTrashed()->max('id') + 1;
                $subscription->reference = 'SUB-' . str_pad($last, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function package()
    {
        return $this->belongsTo(HostingPackage::class, 'hosting_package_id');
    }

    public function domain()
    {
        return $this->belongsTo(Domain::class);
    }

    public function renewals()
    {
        return $this->hasMany(SubscriptionRenewal::class);
    }

    public function refreshStatus(): void
    {
        if (in_array($this->status, ['cancelled', 'suspended', 'pending'])) {
            return;
        }
        if (! $this->expiry_date) return;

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