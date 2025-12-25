<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use Illuminate\Http\Request;

class ClinicController extends Controller
{
    public function show(Clinic $clinic)
    {
        // Load the clinic with its country and services, eager load users (staff) with their profiles and specialties
        $clinic->load(['country', 'services', 'photos', 'primaryPhoto']);
        
        // Increment view count
        $clinic->incrementViews();
        
        // Get all users (staff) associated with this clinic
        $surgeons = $clinic->users()
            ->with(['profile', 'specialties', 'professionalRole'])
            ->whereHas('roles', function($query) {
                $query->where('name', 'user');
            })
            ->orderBy('name')
            ->get();

        return view('clinics.show', compact('clinic', 'surgeons'));
    }
}
