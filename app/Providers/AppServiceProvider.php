<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        
    // Override mail config from the settings table when not in CLI
    // (CLI uses .env so `php artisan` commands still work even if DB isn't seeded)
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
            $config = [
                'mail.default'                 => \App\Models\Setting::get('mail_mailer', env('MAIL_MAILER', 'smtp')),
                'mail.mailers.smtp.host'       => \App\Models\Setting::get('mail_host', env('MAIL_HOST', 'smtp.gmail.com')),
                'mail.mailers.smtp.port'       => (int) \App\Models\Setting::get('mail_port', env('MAIL_PORT', 587)),
                'mail.mailers.smtp.username'   => \App\Models\Setting::get('mail_username', env('MAIL_USERNAME')),
                'mail.mailers.smtp.password'   => \App\Models\Setting::get('mail_password', env('MAIL_PASSWORD')),
                'mail.mailers.smtp.encryption' => \App\Models\Setting::get('mail_encryption', env('MAIL_ENCRYPTION', 'tls')),
                'mail.from.address'            => \App\Models\Setting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'sales@lightmantz.com')),
                'mail.from.name'               => \App\Models\Setting::get('mail_from_name', env('MAIL_FROM_NAME', config('app.name'))),
            ];
            config($config);
        }
    } catch (\Throwable $e) {
        // Swallow — DB might not be migrated yet (fresh install, tests, etc.)
    }
}
    }

