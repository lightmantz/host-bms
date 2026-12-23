<?php

namespace App\Console\Commands;

use App\Models\Domain;
use App\Models\Subscription;
use Illuminate\Console\Command;

class RefreshStatuses extends Command
{
    protected $signature = 'bms:refresh-statuses';
    protected $description = 'Recalculate expiring_soon / expired statuses for domains and subscriptions';

    public function handle()
    {
        $domains = Domain::whereNotIn('status', ['cancelled', 'suspended', 'pending_registration', 'pending_renewal'])->get();
        $subs    = Subscription::whereNotIn('status', ['cancelled', 'suspended', 'pending'])->get();

        $domains->each(fn($d) => $d->refreshStatus());
        $subs->each(fn($s) => $s->refreshStatus());

        $this->info("Refreshed {$domains->count()} domains and {$subs->count()} subscriptions.");
        return self::SUCCESS;
    }
}