<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExpenseCategory;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Hosting Server Costs', 'Domain Registration Costs', 'Internet',
            'Rent', 'Electricity', 'Transport', 'Equipment',
            'Software Subscriptions', 'Marketing', 'Employee Expenses', 'Other Expenses',
        ];

        foreach ($categories as $name) {
            ExpenseCategory::firstOrCreate(['name' => $name]);
        }
    }
}