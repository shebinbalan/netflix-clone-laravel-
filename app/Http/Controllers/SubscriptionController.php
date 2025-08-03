<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
class SubscriptionController extends Controller
{
    public function showPlans() {
        return view('subscriptions.plans'); // Create this view
    }

    public function subscribe(Request $request) {
        $request->validate([
            'plan' => 'required|in:free,basic,premium',
        ]);

        $user = Auth::user();

        $renewal = now()->addMonth(); // Example: 1-month renewal

        $user->subscription()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'plan' => $request->plan,
                'status' => 'active',
                'renewal_date' => $renewal,
            ]
        );

        return redirect()->route('profile.edit')->with('status', 'subscription-updated');
    }

    public function cancel(Request $request) {
        $user = Auth::user();

        if ($user->subscription) {
            $user->subscription->update([
                'status' => 'cancelled',
            ]);
        }

        return redirect()->route('profile.edit')->with('status', 'subscription-cancelled');
    }

    public function manage()
    {
        return view('subscriptions.manage', [
            'subscription' => Auth::user()->subscription
        ]);
    }
}
