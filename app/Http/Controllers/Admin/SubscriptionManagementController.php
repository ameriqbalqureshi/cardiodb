<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class SubscriptionManagementController extends Controller
{
    /**
     * Show form to assign/change subscription for a clinic
     */
    public function edit(Clinic $clinic)
    {
        $clinic->load(['subscriptions.plan', 'activeSubscription.plan']);
        $plans = SubscriptionPlan::active()->forClinics()->ordered()->get();
        
        return view('admin.subscriptions.edit', compact('clinic', 'plans'));
    }

    /**
     * Assign or update subscription for a clinic
     */
    public function update(Request $request, Clinic $clinic)
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'status' => 'required|in:trial,active,cancelled,expired,suspended',
            'trial_ends_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'next_billing_date' => 'nullable|date',
            'amount_paid' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string',
            'transaction_id' => 'nullable|string',
            'auto_renew' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $plan = SubscriptionPlan::findOrFail($request->plan_id);

        // Cancel existing active subscription if any
        $existingSubscription = $clinic->subscriptions()
            ->whereIn('status', ['active', 'trial'])
            ->first();

        if ($existingSubscription) {
            $existingSubscription->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);
        }

        // Create new subscription
        $subscription = Subscription::create([
            'subscribable_type' => Clinic::class,
            'subscribable_id' => $clinic->id,
            'subscription_plan_id' => $plan->id,
            'status' => $request->status,
            'starts_at' => now(),
            'trial_ends_at' => $request->trial_ends_at,
            'ends_at' => $request->ends_at,
            'next_billing_date' => $request->next_billing_date,
            'amount_paid' => $request->amount_paid,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'auto_renew' => $request->has('auto_renew'),
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.clinics.index')
            ->with('status', 'Subscription assigned successfully to ' . $clinic->name);
    }

    /**
     * Cancel a subscription
     */
    public function cancel(Clinic $clinic, Subscription $subscription)
    {
        if ($subscription->subscribable_id !== $clinic->id) {
            abort(404);
        }

        $subscription->cancel();

        return back()->with('status', 'Subscription cancelled successfully');
    }

    /**
     * Reactivate a cancelled subscription
     */
    public function reactivate(Clinic $clinic, Subscription $subscription)
    {
        if ($subscription->subscribable_id !== $clinic->id) {
            abort(404);
        }

        $subscription->update([
            'status' => 'active',
            'cancelled_at' => null,
        ]);

        return back()->with('status', 'Subscription reactivated successfully');
    }
}
