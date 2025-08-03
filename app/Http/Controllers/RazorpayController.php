<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Subscription;
use App\Models\Payment;
use Auth;

class RazorpayController extends Controller
{
   public function showCheckout(Request $request)
    {
        $plan = $request->input('plan');
        $amount = $plan === 'basic' ? 19900 : ($plan === 'premium' ? 49900 : 0); // amount in paise

        return view('razorpay.checkout', compact('plan', 'amount'));
    }

    public function verifyPayment(Request $request)
    {
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

            $user = Auth::user();

            // Save payment
            $payment = Payment::create([
                'user_id' => $user->id,
                'subscription_id' => null, // Will update below
                'gateway' => 'razorpay',
                'transaction_id' => $request->razorpay_payment_id,
                'amount' => $request->amount / 100,
                'status' => 'success',
                'response' => json_encode($request->all()),
            ]);

            // Create or update subscription
            $subscription = Subscription::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'plan' => $request->plan,
                    'renewal_date' => now()->addMonth(),
                    'status' => 'active',
                ]
            );

            // Update subscription_id in payment
            $payment->subscription_id = $subscription->id;
            $payment->save();

            return redirect()->route('dashboard')->with('success', 'Payment successful and subscription activated!');
        } catch (\Exception $e) {
            return back()->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }
}
