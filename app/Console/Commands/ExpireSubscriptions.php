<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;

class ExpireSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark expired subscriptions and trials as expired';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired subscriptions...');

        // Expire subscriptions that have passed their end date
        $expiredSubscriptions = Subscription::where('status', 'active')
            ->whereNotNull('ends_at')
            ->where('ends_at', '<=', now())
            ->get();

        foreach ($expiredSubscriptions as $subscription) {
            $subscription->update(['status' => 'expired']);
            $this->info("Expired subscription #{$subscription->id} for {$subscription->subscribable->name}");
        }

        // Expire trials that have ended
        $expiredTrials = Subscription::where('status', 'trial')
            ->whereNotNull('trial_ends_at')
            ->where('trial_ends_at', '<=', now())
            ->get();

        foreach ($expiredTrials as $subscription) {
            $subscription->update(['status' => 'expired']);
            $this->info("Expired trial #{$subscription->id} for {$subscription->subscribable->name}");
        }

        $totalExpired = $expiredSubscriptions->count() + $expiredTrials->count();

        if ($totalExpired === 0) {
            $this->info('No subscriptions to expire.');
        } else {
            $this->info("Total expired: {$totalExpired}");
        }

        return Command::SUCCESS;
    }
}

