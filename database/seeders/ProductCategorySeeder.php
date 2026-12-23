<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductCategory;
use App\Models\Supplier;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Accessories', 'Computer Hardware', 'Networking', 'Software Licenses', 'Storage'] as $name) {
            ProductCategory::firstOrCreate(['name' => $name]);
        }

        foreach (['Tech Distributors Ltd', 'Arusha Computers', 'Local Vendors'] as $name) {
            Supplier::firstOrCreate(['name' => $name]);
        }
    }
}