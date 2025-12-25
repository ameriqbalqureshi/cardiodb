<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Country;
use App\Models\ProfessionalRole;
use App\Models\Specialty;
use Illuminate\Http\Request;

class DirectoryController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->with(['profile.country', 'professionalRole', 'clinics', 'specialties'])
            ->where('is_active', true);

        // Search by name
        if ($request->filled('name')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%')
                  ->orWhereHas('profile', function($pq) use ($request) {
                      $pq->where('display_name', 'like', '%' . $request->name . '%');
                  });
            });
        }

        // Filter by professional role
        if ($request->filled('role')) {
            $query->where('professional_role_id', $request->role);
        }

        // Filter by country
        if ($request->filled('country')) {
            $query->whereHas('profile', function($q) use ($request) {
                $q->where('country_id', $request->country);
            });
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->whereHas('profile', function($q) use ($request) {
                $q->where('city', 'like', '%' . $request->city . '%');
            });
        }

        // Filter by specialty
        if ($request->filled('specialty')) {
            $query->whereHas('specialties', function($q) use ($request) {
                $q->where('specialties.id', $request->specialty);
            });
        }

        // Order by ranking (profile score and verification), then by name
        $users = $query
            ->leftJoin('profiles', 'users.id', '=', 'profiles.user_id')
            ->select('users.*')
            ->orderByDesc('profiles.profile_score')
            ->orderByDesc('profiles.is_verified')
            ->orderByDesc('profiles.view_count')
            ->orderBy('users.name')
            ->paginate(12)
            ->withQueryString();

        // Get filter options
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $roles = ProfessionalRole::active()->ordered()->get();
        $specialties = Specialty::orderBy('name')->get();

        return view('directory.index', compact('users', 'countries', 'roles', 'specialties'));
    }
}
