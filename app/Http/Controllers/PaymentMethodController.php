<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\StripeClient;

class PaymentMethodController extends Controller
{
    protected ?StripeClient $stripe = null;

    public function __construct()
    {
        $secret = config('services.stripe.secret') ?: env('STRIPE_SECRET');
        if (is_string($secret) && trim($secret) !== '') {
            $this->stripe = new StripeClient($secret);
        }
    }

    public function index()
    {
        if (!$this->stripe) {
            return view('frontend.payment_methods.index', [
                'paymentMethods' => [],
                'intent' => null,
                'stripeConfigured' => false,
            ]);
        }

        $user = Auth::user();

        try {
            if (!$user->stripe_customer_id) {
                $customer = $this->stripe->customers->create([
                    'email' => $user->email,
                    'name'  => $user->name,
                ]);
                $user->stripe_customer_id = $customer->id;
                $user->save();
            }

            $paymentMethods = $this->stripe->paymentMethods->all([
                'customer' => $user->stripe_customer_id,
                'type' => 'card',
            ]);

            $setupIntent = $this->stripe->setupIntents->create([
                'customer' => $user->stripe_customer_id,
                'payment_method_types' => ['card'],
            ]);

            return view('frontend.payment_methods.index', [
                'paymentMethods' => $paymentMethods->data,
                'intent' => $setupIntent,
                'stripeConfigured' => true,
            ]);
        } catch (\Throwable $e) {
            return view('frontend.payment_methods.index', [
                'paymentMethods' => [],
                'intent' => null,
                'stripeConfigured' => false,
            ])->with('error', 'Saved cards are unavailable right now: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        if (!$this->stripe) {
            return redirect()->back()->with('error', 'Card saving is not configured yet. You can pay via UPI, Cashfree, COD, or WhatsApp.');
        }

        $request->validate([
            'payment_method_id' => 'required|string'
        ]);

        $user = Auth::user();

        try {
            $this->stripe->paymentMethods->attach(
                $request->payment_method_id,
                ['customer' => $user->stripe_customer_id]
            );

            return redirect()->route('payment-methods.index')->with('success', 'Payment method added successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($paymentMethodId)
    {
        if (!$this->stripe) {
            return redirect()->back()->with('error', 'Stripe is not configured.');
        }

        try {
            $this->stripe->paymentMethods->detach($paymentMethodId, []);
            return redirect()->route('payment-methods.index')->with('success', 'Payment method removed successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
