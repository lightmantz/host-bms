<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'dashboard', 'users', 'customers', 'hosting_packages', 'domains',
            'subscriptions', 'services', 'products', 'invoices', 'payments',
            'expenses', 'repair_jobs', 'projects', 'communications',
            'reports', 'settings', 'audit_logs',
        ];

        $actions = ['view', 'create', 'edit', 'delete'];
        $permissions = [];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $perm = "{$module}.{$action}";
                Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
                $permissions[] = $perm;
            }
        }

        // Special permissions
        $specials = ['payments.reverse', 'invoices.email', 'reminders.resend', 'reports.export'];
        foreach ($specials as $special) {
            Permission::firstOrCreate(['name' => $special, 'guard_name' => 'web']);
        }

        // Roles
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $adminPermissions = array_diff($permissions, ['users.delete', 'settings.delete']);
        $admin->syncPermissions($adminPermissions);

        $accountant = Role::firstOrCreate(['name' => 'Accountant', 'guard_name' => 'web']);
        $accountant->syncPermissions([
            'dashboard.view', 'invoices.view', 'invoices.create', 'invoices.edit',
            'invoices.email', 'payments.view', 'payments.create', 'payments.edit',
            'payments.reverse', 'expenses.view', 'expenses.create', 'expenses.edit',
            'reports.view', 'reports.export', 'customers.view', 'communications.view',
            'communications.create',
        ]);

        $technician = Role::firstOrCreate(['name' => 'Technical Officer', 'guard_name' => 'web']);
        $technician->syncPermissions([
            'dashboard.view', 'customers.view', 'domains.view', 'domains.edit',
            'subscriptions.view', 'subscriptions.edit', 'services.view',
            'repair_jobs.view', 'repair_jobs.create', 'repair_jobs.edit',
            'projects.view', 'projects.edit', 'communications.view',
            'communications.create',
        ]);
    }
}