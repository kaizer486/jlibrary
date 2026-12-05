<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Services\SubscriptionPaymentService;
use Illuminate\Console\Command;

class MaintainSubscriptions extends Command
{
    protected $signature = 'subscriptions:maintain';

    protected $description = 'Verify pending PesaPal subscription payments and expire overdue subscriptions';

    public function handle(SubscriptionPaymentService $payments): int
    {
        $checked = $payments->syncPendingPayments();

        $expired = 0;

        Subscription::where('status', 'active')
            ->whereNotNull('ends_at')
            ->where('ends_at', '<=', now())
            ->orderBy('id')
            ->get()
            ->each(function (Subscription $subscription) use (&$expired) {
                $subscription->expire();
                $expired++;
            });

        $this->info("Pending payments checked: {$checked}. Subscriptions expired: {$expired}.");

        return self::SUCCESS;
    }
}
