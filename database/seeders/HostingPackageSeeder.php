<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HostingPackage;
use App\Models\PackageFeature;

class HostingPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Business Start-up',
                'code' => 'BS-START',
                'description' => 'Great for small websites and starter projects',
                'price' => 135000,
                'billing_cycle' => 'annually',
                'disk_space' => '5 GB',
                'bandwidth' => '50 GB',
                'websites' => 1,
                'email_accounts' => 5,
                'databases' => 2,
                'ssl_available' => true,
                'backup_available' => true,
                'control_panel_available' => true,
            ],
            [
                'name' => 'Medium SME',
                'code' => 'BS-SME',
                'description' => 'For growing SMEs',
                'price' => 155000,
                'billing_cycle' => 'annually',
                'disk_space' => '20 GB',
                'bandwidth' => '200 GB',
                'websites' => 5,
                'email_accounts' => 20,
                'databases' => 10,
                'ssl_available' => true,
                'backup_available' => true,
                'control_panel_available' => true,
            ],
            [
                'name' => 'Business Professional',
                'code' => 'BS-PRO',
                'description' => 'Full-featured plan for professional businesses',
                'price' => 200000,
                'billing_cycle' => 'annually',
                'disk_space' => '50 GB',
                'bandwidth' => 'Unlimited',
                'websites' => 20,
                'email_accounts' => 100,
                'databases' => 50,
                'ssl_available' => true,
                'backup_available' => true,
                'control_panel_available' => true,
            ],
        ];

        foreach ($packages as $pkg) {
            HostingPackage::firstOrCreate(['code' => $pkg['code']], $pkg);
        }
    }
}