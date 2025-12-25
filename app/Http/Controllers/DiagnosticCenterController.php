<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\Country;
use App\Models\Service;
use Illuminate\Http\Request;

class DiagnosticCenterController extends Controller
{
    public function index(Request $request)
    {
        $query = Clinic::query()
            ->with(['country', 'services', 'activeSubscription.plan', 'primaryPhoto'])
            ->diagnostic(); // Use the diagnostic scope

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

        // Get filter options - only diagnostic services
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $services = Service::active()
            ->whereIn('name', [
                'CT Scan', 'MRI Scan', 'X-Ray', 'Ultrasound', 'Mammography', 'PET Scan',
                'Echocardiography', 'ECG/EKG', 'Stress Test', 'Holter Monitor', 'Angiography',
                'Blood Tests', 'Urine Analysis', 'Pathology', 'Microbiology', 'Genetic Testing',
                'Biopsy', 'Hormone Testing', 'Allergy Testing', 'Endoscopy', 'Colonoscopy',
                'Bronchoscopy', 'EEG', 'EMG', 'Doppler Ultrasound', 'Bone Density Scan'
            ])
            ->ordered()
            ->get();

        return view('diagnostic-centers.index', compact('facilities', 'countries', 'services'));
    }
}
