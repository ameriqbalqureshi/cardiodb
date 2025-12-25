<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfessionalRole;
use Illuminate\Http\Request;

class ProfessionalRoleController extends Controller
{
    /**
     * Display a listing of professional roles
     */
    public function index()
    {
        $roles = ProfessionalRole::withCount('users')->orderBy('sort_order')->get();
        
        return view('admin.professional-roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role
     */
    public function create()
    {
        return view('admin.professional-roles.create');
    }

    /**
     * Store a newly created role
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:professional_roles,name',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        ProfessionalRole::create($validated);

        return redirect()->route('admin.professional-roles.index')
            ->with('success', 'Professional role created successfully.');
    }

    /**
     * Show the form for editing the role
     */
    public function edit(ProfessionalRole $professionalRole)
    {
        return view('admin.professional-roles.edit', compact('professionalRole'));
    }

    /**
     * Update the specified role
     */
    public function update(Request $request, ProfessionalRole $professionalRole)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:professional_roles,name,' . $professionalRole->id,
            'description' => 'nullable|string|max:500',
            'sort_order' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $professionalRole->update($validated);

        return redirect()->route('admin.professional-roles.index')
            ->with('success', 'Professional role updated successfully.');
    }

    /**
     * Remove the specified role
     */
    public function destroy(ProfessionalRole $professionalRole)
    {
        // Prevent deletion if users have this role
        if ($professionalRole->users()->count() > 0) {
            return back()->with('error', 'Cannot delete role: ' . $professionalRole->users()->count() . ' user(s) currently have this role.');
        }

        $professionalRole->delete();

        return redirect()->route('admin.professional-roles.index')
            ->with('success', 'Professional role deleted successfully.');
    }

    /**
     * Toggle active status
     */
    public function toggleActive(ProfessionalRole $professionalRole)
    {
        $professionalRole->update([
            'is_active' => !$professionalRole->is_active,
        ]);

        $status = $professionalRole->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Professional role {$status} successfully.");
    }
}
