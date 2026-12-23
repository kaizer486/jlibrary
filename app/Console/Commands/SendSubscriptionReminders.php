<?php

namespace App\Console\Commands;

use App\Models\Institution;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\SubscriptionReminderNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class SendSubscriptionReminders extends Command
{
    protected $signature = 'subscription:send-reminders';
    protected $description = 'Send subscription expiry reminders to users and institutions';

    /**
     * Thresholds in descending order: days remaining => column.
     * A reminder is sent for each threshold that has been reached
     * (daysLeft <= threshold) and has not been sent yet.
     */
    private const REMINDER_THRESHOLDS = [
        30 => 'reminder_30_sent_at',
        15 => 'reminder_15_sent_at',
        7  => 'reminder_7_sent_at',
        3  => 'reminder_3_sent_at',
        1  => 'reminder_1_sent_at',
    ];

    public function handle(): int
    {
        $this->info('Sending subscription reminders...');

        $this->sendInstitutionReminders();
        $this->sendUserReminders();

        $this->info('Subscription reminders sent successfully!');
        return Command::SUCCESS;
    }

    private function sendInstitutionReminders(): void
    {
        $subscriptions = Subscription::where('subscribable_type', Institution::class)
            ->where('status', 'active')
            ->where('ends_at', '>', Carbon::now())
            ->with('subscribable')
            ->get();

        $this->info("Found {$subscriptions->count()} active institution subscriptions.");

        foreach ($subscriptions as $subscription) {
            $institution = $subscription->subscribable;
            if ($institution) {
                $this->processSubscription($institution, $subscription, 'institution');
            }
        }
    }

    private function sendUserReminders(): void
    {
        $subscriptions = Subscription::where('subscribable_type', User::class)
            ->where('status', 'active')
            ->where('ends_at', '>', Carbon::now())
            ->with('subscribable')
            ->get();

        $this->info("Found {$subscriptions->count()} active user subscriptions.");

        foreach ($subscriptions as $subscription) {
            $user = $subscription->subscribable;
            if ($user) {
                $this->processSubscription($user, $subscription, 'user');
            }
        }
    }

    /**
     * Send every unsent reminder threshold that has been reached for this subscription.
     */
    private function processSubscription($subscribable, Subscription $subscription, string $type): void
    {
        $daysLeft = $subscription->daysRemaining();

        foreach (self::REMINDER_THRESHOLDS as $threshold => $field) {
            if ($daysLeft > $threshold) {
                // This threshold hasn't been reached yet.
                continue;
            }

            if (!$this->shouldSendReminder($subscribable, $field)) {
                // Already sent.
                continue;
            }

            $notifiables = $this->getNotifiables($subscribable, $type);

            foreach ($notifiables as $notifiable) {
                try {
                    $notifiable->notify(new SubscriptionReminderNotification($subscription, $daysLeft, $type));

                    $displayName = $notifiable->full_name
                        ?? $notifiable->name
                        ?? $notifiable->email
                        ?? 'Unknown';

                    $this->info("Sent reminder to: {$displayName} ({$type}) - {$daysLeft} days left [threshold {$threshold}d]");
                } catch (\Throwable $e) {
                    $this->error("Failed to send reminder: " . $e->getMessage());
                }
            }

            // Mark this threshold as sent for the owner (even if the email failed —
            // avoid spamming on every run; check logs for failures).
            $this->markReminderSent($subscribable, $field);
        }
    }

    private function getNotifiables($subscribable, string $type): array
    {
        if ($type === 'institution') {
            if (method_exists($subscribable, 'admins')) {
                $admins = $subscribable->admins()->get();
                if ($admins->isNotEmpty()) {
                    return $admins->all();
                }
            }

            $owner = $subscribable->user ?? null;
            return $owner ? [$owner] : [$subscribable];
        }

        return [$subscribable];
    }

    private function shouldSendReminder($subscribable, string $field): bool
    {
        return is_null($subscribable->$field);
    }

    private function markReminderSent($subscribable, string $field): void
    {
        $subscribable->update([$field => Carbon::now()]);
    }
}