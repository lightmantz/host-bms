<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageFeature extends Model
{
    protected $fillable = ['hosting_package_id', 'feature_name', 'feature_value'];

    public function package()
    {
        return $this->belongsTo(HostingPackage::class, 'hosting_package_id');
    }
}