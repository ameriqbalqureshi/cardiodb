<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\Country;
use App\Models\Service;
use Illuminate\Http\Request;

class ClinicSearchController extends Controller
{
    public function index(Request $request)
    {
        $query = Clinic::query()->with(['country', 'services', 'activeSubscription.plan', 'primaryPhoto']);

        // Show all healthcare services (subscription optional for visibility)
        // Services without subscriptions can still be listed but with limited features
        // Uncomment below to show only subscribed services:
        /*
        $query->whereHas('subscriptions', function ($q) {
            $q->whereIn('status', ['active', 'trial'])
                ->where(function ($q2) {
                    $q2->whereNull('ends_at')
                        ->orWhere('ends_at', '>', now());
                })
                ->where(function ($q3) {
                    $q3->where('status', '!=', 'trial')
                        ->orWhere(function ($q4) {
                            $q4->where('status', 'trial')
                                ->where(function ($q5) {
                                    $q5->whereNull('trial_ends_at')
                                        ->orWhere('trial_ends_at', '>', now());
                                });
                        });
                });
        });
        */

        // Search by name
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Filter by country
        if ($request->filled('country')) {
            $query->where('country_id', $request->country);
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        // Filter by state
        if ($request->filled('state')) {
            $query->where('state', 'like', '%' . $request->state . '%');
        }

        // Filter by service
        if ($request->filled('service')) {
            $query->whereHas('services', function ($q) use ($request) {
                $q->where('services.id', $request->service);
            });
        }

        // Filter by facility type
        if ($request->filled('facility_type')) {
            $query->where('facility_type', $request->facility_type);
        }

        // Get clinics with staff count and order by ranking
        // Sort by subscription status first (active first, expired last)
        $clinics = $query
            ->withCount('users')
            ->leftJoin('subscriptions', function($join) {
                $join->on('clinics.id', '=', 'subscriptions.subscribable_id')
                     ->where('subscriptions.subscribable_type', '=', 'App\\Models\\Clinic')
                     ->where(function($query) {
                         $query->where('subscriptions.status', 'active')
                               ->orWhere('subscriptions.status', 'trial');
                     })
                     ->where(function($query) {
                         $query->whereNull('subscriptions.ends_at')
                               ->orWhere('subscriptions.ends_at', '>', now());
                     });
            })
            ->selectRaw('clinics.*, CASE WHEN subscriptions.id IS NOT NULL THEN 0 ELSE 1 END as is_expired')
            ->orderBy('is_expired')
            ->orderByDesc('clinics.ranking_score')
            ->orderByDesc('clinics.view_count')
            ->orderBy('clinics.name')
            ->paginate(20)
            ->withQueryString();

        // Get filter options
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $services = Service::active()->ordered()->get();

        return view('clinics.search', compact('clinics', 'countries', 'services'));
    }
}
