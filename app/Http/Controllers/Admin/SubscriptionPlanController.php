<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class SubscriptionPlanController extends Controller
{
    /**
     * Display a listing of the subscription plans
     */
    public function index()
    {
        $plans = SubscriptionPlan::orderBy('price')->get();
        return view('admin.subscription-plans.index', compact('plans'));
    }

    /**
     * Show the form for creating a new subscription plan
     */
    public function create()
    {
        return view('admin.subscription-plans.create');
    }

    /**
     * Store a newly created subscription plan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:subscription_plans'],
            'description' => ['nullable', 'string'],
            'entity_type' => ['required', 'in:clinic,business'],
            'price' => ['required', 'numeric', 'min:0'],
            'annual_price' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'billing_cycle_days' => ['required', 'integer', 'min:1'],
            'max_staff' => ['nullable', 'integer', 'min:0'],
            'max_services' => ['nullable', 'integer', 'min:0'],
            'max_photos' => ['nullable', 'integer', 'min:0'],
            'featured_listing' => ['boolean'],
            'priority_placement' => ['boolean'],
            'analytics_access' => ['boolean'],
            'social_media_links' => ['boolean'],
            'contact_form' => ['boolean'],
            'appointment_booking' => ['boolean'],
            'verified_badge' => ['boolean'],
            'custom_branding' => ['boolean'],
            'is_active' => ['boolean'],
            'is_popular' => ['boolean'],
            'trial_days' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['features'] = $this->buildFeatures($validated);

        SubscriptionPlan::create($validated);

        return redirect()->route('admin.subscription-plans.index')
            ->with('status', 'Subscription plan created successfully.');
    }

    /**
     * Show the form for editing the subscription plan
     */
    public function edit(SubscriptionPlan $subscriptionPlan)
    {
        return view('admin.subscription-plans.edit', compact('subscriptionPlan'));
    }

    /**
     * Update the subscription plan
     */
    public function update(Request $request, SubscriptionPlan $subscriptionPlan)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:subscription_plans,slug,' . $subscriptionPlan->id],
            'description' => ['nullable', 'string'],
            'entity_type' => ['required', 'in:clinic,business'],
            'price' => ['required', 'numeric', 'min:0'],
            'annual_price' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'billing_cycle_days' => ['required', 'integer', 'min:1'],
            'max_staff' => ['nullable', 'integer', 'min:0'],
            'max_services' => ['nullable', 'integer', 'min:0'],
            'max_photos' => ['nullable', 'integer', 'min:0'],
            'featured_listing' => ['boolean'],
            'priority_placement' => ['boolean'],
            'analytics_access' => ['boolean'],
            'social_media_links' => ['boolean'],
            'contact_form' => ['boolean'],
            'appointment_booking' => ['boolean'],
            'verified_badge' => ['boolean'],
            'custom_branding' => ['boolean'],
            'is_active' => ['boolean'],
            'is_popular' => ['boolean'],
            'trial_days' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['features'] = $this->buildFeatures($validated);

        $subscriptionPlan->update($validated);

        return redirect()->route('admin.subscription-plans.index')
            ->with('status', 'Subscription plan updated successfully.');
    }

    /**
     * Remove the subscription plan
     */
    public function destroy(SubscriptionPlan $subscriptionPlan)
    {
        // Check if any active subscriptions are using this plan
        if ($subscriptionPlan->subscriptions()->whereIn('status', ['active', 'trial'])->exists()) {
            return back()->with('error', 'Cannot delete a plan that has active subscriptions.');
        }

        $subscriptionPlan->delete();

        return redirect()->route('admin.subscription-plans.index')
            ->with('status', 'Subscription plan deleted successfully.');
    }

    /**
     * Build features JSON from form inputs
     */
    private function buildFeatures($data)
    {
        $features = [];
        
        if ($data['max_staff']) {
            $features[] = $data['max_staff'] . ' staff members';
        }
        if ($data['max_services']) {
            $features[] = $data['max_services'] . ' services';
        }
        if ($data['max_photos']) {
            $features[] = $data['max_photos'] . ' gallery photos';
        }
        if ($data['featured_listing'] ?? false) {
            $features[] = 'Featured listing';
        }
        if ($data['priority_placement'] ?? false) {
            $features[] = 'Priority placement in search';
        }
        if ($data['analytics_access'] ?? false) {
            $features[] = 'Analytics dashboard';
        }
        if ($data['social_media_links'] ?? false) {
            $features[] = 'Social media links';
        }
        if ($data['contact_form'] ?? false) {
            $features[] = 'Contact form';
        }
        if ($data['appointment_booking'] ?? false) {
            $features[] = 'Appointment booking';
        }
        if ($data['verified_badge'] ?? false) {
            $features[] = 'Verified badge';
        }
        if ($data['custom_branding'] ?? false) {
            $features[] = 'Custom branding';
        }

        return json_encode($features);
    }
}
