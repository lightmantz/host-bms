<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    protected $signature = 'bms:test-email {to : Recipient email address}';
    protected $description = 'Send a test email to verify SMTP configuration';

    public function handle()
    {
        $to = $this->argument('to');

        $this->info("Mailer:    " . config('mail.default'));
        $this->info("Host:      " . config('mail.mailers.smtp.host'));
        $this->info("Port:      " . config('mail.mailers.smtp.port'));
        $this->info("Username:  " . config('mail.mailers.smtp.username'));
        $this->info("From:      " . config('mail.from.address'));
        $this->line('');

        try {
            Mail::raw("This is a test email from " . config('app.name') . " sent at " . now(), function ($msg) use ($to) {
                $msg->to($to)->subject('BMS SMTP Test');
            });

            $this->info("✅ Test email sent to {$to}. Check the inbox (and spam folder).");
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("❌ Failed: " . $e->getMessage());
            return self::FAILURE;
        }
    }
}