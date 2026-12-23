<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HostingPackage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'code', 'description', 'price', 'billing_cycle',
        'disk_space', 'bandwidth', 'websites', 'email_accounts',
        'databases', 'ssl_available', 'backup_available',
        'control_panel_available', 'additional_features', 'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'ssl_available' => 'boolean',
        'backup_available' => 'boolean',
        'control_panel_available' => 'boolean',
    ];

    public function features()
    {
        return $this->hasMany(PackageFeature::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}