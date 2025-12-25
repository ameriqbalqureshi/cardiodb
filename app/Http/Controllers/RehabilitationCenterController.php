<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\Country;
use App\Models\Service;
use Illuminate\Http\Request;

class RehabilitationCenterController extends Controller
{
    public function index(Request $request)
    {
        $query = Clinic::query()
            ->with(['country', 'services', 'activeSubscription.plan', 'primaryPhoto'])
            ->rehabilitation(); // Use the rehabilitation scope

        // Only show facilities with active subscriptions
        $query->whereHas('subscriptions', function ($q) {
            $q->whereIn('status', ['active', 'trial'])
                ->where(function ($q2) {
                    $q2->whereNull('ends_at')
                        ->orWhere('ends_at', '>', now());
                });
        });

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

        // Filter by service
        if ($request->filled('service')) {
            $query->whereHas('services', function ($q) use ($request) {
                $q->where('services.id', $request->service);
            });
        }

        // Get facilities with staff count and order by ranking
        $facilities = $query
            ->withCount('users')
            ->orderByDesc('ranking_score')
            ->orderByDesc('view_count')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        // Get filter options - only rehabilitation services
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $services = Service::active()
            ->whereIn('name', [
                'Physiotherapy', 'Sports Rehabilitation', 'Orthopedic Rehabilitation',
                'Post-Surgical Rehabilitation', 'Manual Therapy', 'Exercise Therapy',
                'Occupational Therapy', 'Speech Therapy', 'Cardiac Rehabilitation',
                'Pulmonary Rehabilitation', 'Neurological Rehabilitation', 'Pediatric Rehabilitation',
                'Geriatric Rehabilitation', 'Pain Management', 'Back Pain Treatment',
                'Joint Pain Treatment', 'Electrotherapy', 'Hydrotherapy', 'Massage Therapy',
                'Dry Needling', 'Ultrasound Therapy', 'Laser Therapy', 'Balance Training', 'Gait Training'
            ])
            ->ordered()
            ->get();

        return view('rehabilitation-centers.index', compact('facilities', 'countries', 'services'));
    }
}
