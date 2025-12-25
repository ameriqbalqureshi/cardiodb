<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    /**
     * Display available subscription plans
     */
    public function index()
    {
        $plans = SubscriptionPlan::active()
            ->forClinics()
            ->ordered()
            ->get();

        // Get user's clinics
        $userClinics = Auth::user()->clinics()->with('subscriptions.plan')->get();

        return view('subscriptions.index', compact('plans', 'userClinics'));
    }

    /**
     * Show subscription details for a specific plan
     */
    public function show(SubscriptionPlan $plan)
    {
        $userClinics = Auth::user()->clinics;

        return view('subscriptions.show', compact('plan', 'userClinics'));
    }

    /**
     * Subscribe a clinic to a plan
     */
    public function subscribe(Request $request, SubscriptionPlan $plan)
    {
        $request->validate([
            'clinic_id' => 'required|exists:clinics,id',
        ]);

        $clinic = Clinic::findOrFail($request->clinic_id);

        // Verify user owns this clinic
        if (!Auth::user()->clinics->contains($clinic)) {
            abort(403, 'You do not have permission to manage this clinic.');
        }

        // Check if clinic already has an active subscription
        $existingSubscription = $clinic->subscriptions()
            ->where('status', 'active')
            ->first();

        if ($existingSubscription) {
            return back()->with('error', 'This clinic already has an active subscription. Please cancel it first.');
        }

        // Create subscription
        $subscription = Subscription::create([
            'subscribable_type' => Clinic::class,
            'subscribable_id' => $clinic->id,
            'subscription_plan_id' => $plan->id,
            'status' => $plan->isFree() ? 'active' : 'trial',
            'starts_at' => now(),
            'trial_ends_at' => $plan->isFree() ? null : now()->addDays(30),
            'ends_at' => null, // Ongoing until cancelled
            'next_billing_date' => $plan->isFree() ? null : now()->addDays(30),
            'amount_paid' => $plan->isFree() ? 0 : null,
            'auto_renew' => !$plan->isFree(),
        ]);

        $message = $plan->isFree() 
            ? 'Successfully subscribed to ' . $plan->name . '!'
            : 'Successfully started ' . $plan->name . ' trial! You have 30 days to complete payment.';

        return redirect()->route('subscriptions.index')->with('success', $message);
    }

    /**
     * Cancel a subscription
     */
    public function cancel(Request $request, Subscription $subscription)
    {
        $clinic = $subscription->subscribable;

        // Verify user owns this clinic
        if (!Auth::user()->clinics->contains($clinic)) {
            abort(403, 'You do not have permission to manage this subscription.');
        }

        $subscription->cancel();

        return back()->with('success', 'Subscription cancelled successfully.');
    }

    /**
     * Upgrade/change subscription plan
     */
    public function change(Request $request, Subscription $subscription)
    {
        $request->validate([
            'new_plan_id' => 'required|exists:subscription_plans,id',
        ]);

        $clinic = $subscription->subscribable;

        // Verify user owns this clinic
        if (!Auth::user()->clinics->contains($clinic)) {
            abort(403, 'You do not have permission to manage this subscription.');
        }

        $newPlan = SubscriptionPlan::findOrFail($request->new_plan_id);

        // Cancel old subscription
        $subscription->cancel();

        // Create new subscription
        $newSubscription = Subscription::create([
            'subscribable_type' => Clinic::class,
            'subscribable_id' => $clinic->id,
            'subscription_plan_id' => $newPlan->id,
            'status' => $newPlan->isFree() ? 'active' : 'trial',
            'starts_at' => now(),
            'trial_ends_at' => $newPlan->isFree() ? null : now()->addDays(30),
            'ends_at' => null,
            'next_billing_date' => $newPlan->isFree() ? null : now()->addDays(30),
            'amount_paid' => $newPlan->isFree() ? 0 : null,
            'auto_renew' => !$newPlan->isFree(),
        ]);

        return redirect()->route('subscriptions.index')
            ->with('success', 'Successfully changed to ' . $newPlan->name . '!');
    }
}
