<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['service_code' => 'SRV-REPAIR', 'name' => 'Computer/Laptop Repair', 'category' => 'Repair', 'standard_price' => 30000],
            ['service_code' => 'SRV-MAINT', 'name' => 'Desktop Maintenance', 'category' => 'Repair', 'standard_price' => 25000],
            ['service_code' => 'SRV-PRNTR', 'name' => 'Printer Repair', 'category' => 'Repair', 'standard_price' => 40000],
            ['service_code' => 'SRV-SWINST', 'name' => 'Software & Antivirus Installation', 'category' => 'Software', 'standard_price' => 20000],
            ['service_code' => 'SRV-OSINST', 'name' => 'Operating System Installation', 'category' => 'Software', 'standard_price' => 25000],
            ['service_code' => 'SRV-NETWRK', 'name' => 'Networking', 'category' => 'Network', 'standard_price' => 50000],
            ['service_code' => 'SRV-WEBDEV', 'name' => 'Website Development', 'category' => 'Web', 'standard_price' => 0],
            ['service_code' => 'SRV-WEBMNT', 'name' => 'Website Maintenance', 'category' => 'Web', 'standard_price' => 50000],
            ['service_code' => 'SRV-GRAPHI', 'name' => 'Graphic Design', 'category' => 'Design', 'standard_price' => 30000],
            ['service_code' => 'SRV-CONSLT', 'name' => 'IT Consultancy', 'category' => 'Consulting', 'standard_price' => 50000],
            ['service_code' => 'SRV-DATA', 'name' => 'Data Recovery', 'category' => 'Repair', 'standard_price' => 80000],
        ];

        foreach ($services as $svc) {
            Service::firstOrCreate(['service_code' => $svc['service_code']], $svc);
        }
    }
}