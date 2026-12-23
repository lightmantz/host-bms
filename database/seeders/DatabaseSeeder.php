<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SettingSeeder::class,
            HostingPackageSeeder::class,
            ExpenseCategorySeeder::class,
            EmailTemplateSeeder::class,
            ServiceSeeder::class,
        ]);

        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@hostingbms.co.tz'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $superAdmin->assignRole('Super Admin');

        $accountant = User::firstOrCreate(
            ['email' => 'accountant@hostingbms.co.tz'],
            [
                'name' => 'Accountant User',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $accountant->assignRole('Accountant');

        $tech = User::firstOrCreate(
            ['email' => 'tech@hostingbms.co.tz'],
            [
                'name' => 'Technical Officer',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $tech->assignRole('Technical Officer');
    }
}