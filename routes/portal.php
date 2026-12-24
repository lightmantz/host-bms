<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Portal\PortalAuthController;
use App\Http\Controllers\Portal\PortalDashboardController;

Route::prefix('portal')->name('portal.')->group(function () {

    Route::middleware('guest:portal')->group(function () {
        Route::get('login',  [PortalAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [PortalAuthController::class, 'login']);
    });

    Route::middleware('auth:portal')->group(function () {
        Route::post('logout', [PortalAuthController::class, 'logout'])->name('logout');

        Route::get('/',           [PortalDashboardController::class, 'index'])->name('dashboard');
        Route::get('subscriptions', [PortalDashboardController::class, 'subscriptions'])->name('subscriptions');
        Route::get('domains',       [PortalDashboardController::class, 'domains'])->name('domains');
        Route::get('invoices',      [PortalDashboardController::class, 'invoices'])->name('invoices');
        Route::get('invoices/{invoice}/pdf', [PortalDashboardController::class, 'invoicePdf'])->name('invoices.pdf');
        Route::get('payments',      [PortalDashboardController::class, 'payments'])->name('payments');
        Route::get('profile',       [PortalDashboardController::class, 'profile'])->name('profile');
    });
});