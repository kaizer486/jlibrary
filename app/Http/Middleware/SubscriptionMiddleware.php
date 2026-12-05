<?php

namespace App\Http\Middleware;

use App\Models\Subscription;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

/**
 * Shares $subscriptionBanner with every view (rendered by layouts/librarian.blade.php).
 *
 * By default it only warns. To lock expired institutions out of everything except
 * the subscription pages, create config/subscription.php with:
 *     return ['enforce' => true];
 */
class SubscriptionMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        $institution = $user?->institution;

        if ($institution) {
            $banner = $this->bannerFor($institution);

            if ($banner) {
                View::share('subscriptionBanner', $banner);

                if (
                    $banner['level'] === 'expired'
                    && config('subscription.enforce', false)
                    && !$user->isSuperAdmin()
                    && !$request->routeIs('institution.subscription.*', 'logout')
                ) {
                    return redirect()->route('institution.subscription.index')
                        ->with('warning', $banner['message']);
                }
            }
        }

        return $next($request);
    }

    private function bannerFor($institution): ?array
    {
        $active = Subscription::forInstitution($institution->id)
            ->active()
            ->orderByDesc('ends_at')
            ->first();

        if ($active) {
            $days = $active->daysRemaining();

            if ($days < 1 || $days > 7) {
                return null;
            }

            $level = $active->getExpirationWarningLevel();

            return [
                'level'   => $level,
                'message' => match ($level) {
                    'critical' => '⚠️ Your subscription expires within 24 hours. Please renew now.',
                    'urgent'   => "⚠️ Your subscription expires in {$days} days. Please renew soon.",
                    default    => "📢 Your subscription expires in {$days} days.",
                },
            ];
        }

        // Legacy institutions activated only through the institution columns.
        if ($institution->hasActiveSubscription()) {
            return null;
        }

        if (Subscription::forInstitution($institution->id)->expired()->exists()) {
            return [
                'level'   => 'expired',
                'message' => 'Your subscription has expired. Please renew to continue.',
            ];
        }

        return null;
    }
}
