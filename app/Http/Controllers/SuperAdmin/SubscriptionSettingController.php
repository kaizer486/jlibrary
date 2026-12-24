<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\SubscriptionCommissionService;
use Illuminate\Http\Request;

class SubscriptionSettingController extends Controller
{
    public function __construct(protected SubscriptionCommissionService $commission) {}

    public function index()
    {
        $platformPercent = $this->commission->platformPercent();
        $maxUploaderPercent = $this->commission->maxUploaderPercent();

        return view('super-admin.subscription-settings.index', compact('platformPercent', 'maxUploaderPercent'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'platform_commission_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $this->commission->setPlatformPercent((float) $request->platform_commission_percent);

        return redirect()->route('super-admin.subscription-settings.index')
            ->with('success', 'Platform commission updated.');
    }
}