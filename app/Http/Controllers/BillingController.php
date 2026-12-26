<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BillingController extends Controller
{
    public const PLANS = [
        'starter' => ['price' => 29, 'agents' => 2, 'numbers' => 1],
        'growth' => ['price' => 59, 'agents' => 5, 'numbers' => 3],
        'business' => ['price' => 119, 'agents' => 15, 'numbers' => 10],
    ];

    public function show(Request $request)
    {
        return view('billing.index', [
            'plans' => self::PLANS,
            'workspace' => $request->user()->currentWorkspace(),
        ]);
    }

    /**
     * Creates a Stripe Checkout session for the chosen plan (3-day trial, card required).
     * Wire to Laravel Cashier once STRIPE keys are set.
     */
    public function checkout(Request $request)
    {
        $data = $request->validate([
            'plan' => ['required', 'in:starter,growth,business'],
        ]);

        // TODO: $request->user()->newSubscription('default', <stripe price id>)
        //         ->trialDays(3)->checkout([...]);
        return redirect()->route('billing')
            ->with('status', 'Checkout for '.$data['plan'].' is not connected yet.');
    }
}
