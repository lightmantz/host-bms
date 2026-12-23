<?php

namespace App\Console\Commands;

use App\Services\ReminderService;
use Illuminate\Console\Command;

class SendExpiryReminders extends Command
{
    protected $signature   = 'bms:send-reminders';
    protected $description = 'Send scheduled expiry reminder emails for domains & hosting subscriptions';

    public function handle(ReminderService $service)
    {
        $result = $service->run();

        $this->info("Sent: {$result['subscriptions']} subscription, {$result['domains']} domain reminders.");
        $this->line("Skipped (already sent / disabled): {$result['skipped']}");
        if ($result['failed'] > 0) {
            $this->error("Failed: {$result['failed']}");
        }
        return self::SUCCESS;
    }
}