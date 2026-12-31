<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HostingPackageController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\RepairJobController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReminderLogController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ProfileController;

Route::middleware(['auth'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Profile (top-right dropdown) ────────────────────────────
    Route::get('profile',           [ProfileController::class, 'show'])->name('profile.view');
    Route::get('profile/edit',      [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // ── Users ───────────────────────────────────────────────────
    Route::middleware('permission:users.view')->group(function () {
        Route::resource('users', UserController::class);
    });

    // ── Customers ───────────────────────────────────────────────
    Route::middleware('permission:customers.view')->group(function () {
        Route::resource('customers', CustomerController::class);
        Route::post('customers/{customer}/contacts', [CustomerController::class, 'storeContact'])->name('customers.contacts.store');
        Route::delete('customers/{customer}/contacts/{contact}', [CustomerController::class, 'destroyContact'])->name('customers.contacts.destroy');
        Route::post('customers/{customer}/enable-portal', [CustomerController::class, 'enablePortal'])->name('customers.portal.enable');
    });

    // ── Hosting Packages ────────────────────────────────────────
    Route::middleware('permission:hosting_packages.view')->group(function () {
        Route::resource('hosting-packages', HostingPackageController::class);
    });

    // ── Domains ─────────────────────────────────────────────────
    Route::middleware('permission:domains.view')->group(function () {
        Route::get('domains/{domain}/renew', [DomainController::class, 'showRenewForm'])->name('domains.renew.form');
        Route::post('domains/{domain}/renew', [DomainController::class, 'renew'])->name('domains.renew');
        Route::post('domains/{domain}/invoice', [DomainController::class, 'generateInvoice'])->name('domains.invoice');
        Route::resource('domains', DomainController::class);
    });

    // ── Subscriptions ───────────────────────────────────────────
    Route::middleware('permission:subscriptions.view')->group(function () {
        Route::get('subscriptions/{subscription}/renew', [SubscriptionController::class, 'showRenewForm'])->name('subscriptions.renew.form');
        Route::post('subscriptions/{subscription}/renew', [SubscriptionController::class, 'renew'])->name('subscriptions.renew');
        Route::post('subscriptions/{subscription}/suspend', [SubscriptionController::class, 'suspend'])->name('subscriptions.suspend');
        Route::post('subscriptions/{subscription}/reactivate', [SubscriptionController::class, 'reactivate'])->name('subscriptions.reactivate');
        Route::post('subscriptions/{subscription}/cancel', [SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
        Route::post('subscriptions/{subscription}/invoice', [SubscriptionController::class, 'generateInvoice'])->name('subscriptions.invoice');
        Route::resource('subscriptions', SubscriptionController::class);
    });

    // ── Services ────────────────────────────────────────────────
    Route::middleware('permission:services.view')->group(function () {
        Route::resource('services', ServiceController::class);
    });

    // ── Inventory ───────────────────────────────────────────────
    Route::middleware('permission:products.view')->group(function () {
        Route::post('products/{product}/stock', [ProductController::class, 'adjustStock'])->name('products.stock');
        Route::resource('products', ProductController::class);
    });

    // ── Invoices ────────────────────────────────────────────────
    Route::middleware('permission:invoices.view')->group(function () {
        Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
        Route::post('invoices/{invoice}/email', [InvoiceController::class, 'email'])->name('invoices.email');
        Route::post('invoices/{invoice}/cancel', [InvoiceController::class, 'cancel'])->name('invoices.cancel');
        Route::post('invoices/{invoice}/issue', [InvoiceController::class, 'issue'])->name('invoices.issue');
        Route::resource('invoices', InvoiceController::class);
    });

    // ── Payments ────────────────────────────────────────────────
    Route::middleware('permission:payments.view')->group(function () {
        Route::get('payments/{payment}/receipt/pdf', [PaymentController::class, 'receiptPdf'])->name('payments.receipt.pdf');
        Route::post('payments/{payment}/reverse', [PaymentController::class, 'reverse'])->name('payments.reverse');
        Route::resource('payments', PaymentController::class);
    });

    // ── Expenses ────────────────────────────────────────────────
    Route::middleware('permission:expenses.view')->group(function () {
        Route::post('expenses/{expense}/approve', [ExpenseController::class, 'approve'])->name('expenses.approve');
        Route::post('expenses/{expense}/reject', [ExpenseController::class, 'reject'])->name('expenses.reject');
        Route::resource('expenses', ExpenseController::class);
    });

    // ── Repair Jobs ─────────────────────────────────────────────
    Route::middleware('permission:repair_jobs.view')->group(function () {
        Route::get('repair-jobs/{repairJob}/card', [RepairJobController::class, 'card'])->name('repair-jobs.card');
        Route::post('repair-jobs/{repairJob}/status', [RepairJobController::class, 'updateStatus'])->name('repair-jobs.status');
        Route::post('repair-jobs/{repairJob}/parts', [RepairJobController::class, 'addPart'])->name('repair-jobs.parts.store');
        Route::delete('repair-jobs/{repairJob}/parts/{part}', [RepairJobController::class, 'removePart'])->name('repair-jobs.parts.destroy');
        Route::post('repair-jobs/{repairJob}/invoice', [RepairJobController::class, 'generateInvoice'])->name('repair-jobs.invoice');
        Route::resource('repair-jobs', RepairJobController::class)->parameters(['repair-jobs' => 'repairJob']);
    });

    // ── Projects ────────────────────────────────────────────────
    Route::middleware('permission:projects.view')->group(function () {
        Route::post('projects/{project}/milestones', [ProjectController::class, 'storeMilestone'])->name('projects.milestones.store');
        Route::post('projects/{project}/milestones/{milestone}/complete', [ProjectController::class, 'completeMilestone'])->name('projects.milestones.complete');
        Route::delete('projects/{project}/milestones/{milestone}', [ProjectController::class, 'destroyMilestone'])->name('projects.milestones.destroy');
        Route::post('projects/{project}/tasks', [ProjectController::class, 'storeTask'])->name('projects.tasks.store');
        Route::post('projects/{project}/tasks/{task}/toggle', [ProjectController::class, 'toggleTask'])->name('projects.tasks.toggle');
        Route::delete('projects/{project}/tasks/{task}', [ProjectController::class, 'destroyTask'])->name('projects.tasks.destroy');
        Route::post('projects/{project}/invoice', [ProjectController::class, 'generateInvoice'])->name('projects.invoice');
        Route::resource('projects', ProjectController::class);
    });

    // ── Communications ──────────────────────────────────────────
    Route::middleware('permission:communications.view')->group(function () {
        Route::post('communications/{communication}/resend', [CommunicationController::class, 'resend'])->name('communications.resend');
        Route::resource('communications', CommunicationController::class)->except(['edit', 'update']);
    });

    // ── Reports ─────────────────────────────────────────────────
    Route::middleware('permission:reports.view')->group(function () {
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('reports/hosting', [ReportController::class, 'hosting'])->name('reports.hosting');
        Route::get('reports/domains', [ReportController::class, 'domains'])->name('reports.domains');
        Route::get('reports/financial', [ReportController::class, 'financial'])->name('reports.financial');
        Route::get('reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
        Route::get('reports/operations', [ReportController::class, 'operations'])->name('reports.operations');
        Route::get('reports/{type}/export/{format}', [ReportController::class, 'export'])->name('reports.export');
    });

    // ── Reminders ───────────────────────────────────────────────
    Route::middleware('permission:subscriptions.view')->group(function () {
        Route::get('reminders', [ReminderLogController::class, 'index'])->name('reminders.index');
        Route::post('reminders/run', function () {
            $r = app(\App\Services\ReminderService::class)->run();
            return back()->with('success', "Reminder run complete: {$r['subscriptions']} subscription + {$r['domains']} domain sent, {$r['skipped']} skipped, {$r['failed']} failed.");
        })->name('reminders.run');
    });

    // ── Settings ────────────────────────────────────────────────
    Route::middleware('permission:settings.view')->group(function () {
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
    });

    // ── Audit Logs ──────────────────────────────────────────────
    Route::middleware('permission:audit_logs.view')->group(function () {
        Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('audit-logs/{auditLog}', [AuditLogController::class, 'show'])->name('audit-logs.show');
    });

    // ── Exports ─────────────────────────────────────────────────
    Route::get('exports/customers',     [ExportController::class, 'customers'])->name('exports.customers');
    Route::get('exports/users',         [ExportController::class, 'users'])->name('exports.users');
    Route::get('exports/domains',       [ExportController::class, 'domains'])->name('exports.domains');
    Route::get('exports/subscriptions', [ExportController::class, 'subscriptions'])->name('exports.subscriptions');
    Route::get('exports/payments',      [ExportController::class, 'payments'])->name('exports.payments');
    Route::get('exports/inventory',     [ExportController::class, 'inventory'])->name('exports.inventory');
});

require __DIR__.'/auth.php';