<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Clinic;
use App\Models\Specialty;
use App\Models\ProfessionalRole;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles', 'profile', 'professionalRole')->orderBy('created_at', 'desc');

        // Filter by search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        // Filter by role
        if ($request->filled('role')) {
            $role = $request->input('role');
            $query->whereHas('roles', function ($q) use ($role) {
                $q->where('name', $role);
            });
        }

        // Filter by professional role
        if ($request->filled('professional_role')) {
            $query->where('professional_role_id', $request->input('professional_role'));
        }

        // Filter by status
        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $users = $query->paginate(15);
        $roles = \Spatie\Permission\Models\Role::all();
        $professionalRoles = ProfessionalRole::where('is_active', true)->orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles', 'professionalRoles'));
    }

    public function show(User $user)
    {
        $user->load('roles', 'profile', 'clinics.country', 'clinics.subscription.plan', 'specialties');
        return view('admin.users.show', compact('user'));
    }

    public function updateVerification(Request $request, User $user)
    {
        $validated = $request->validate([
            'is_verified' => 'required|boolean',
        ]);

        if ($user->profile) {
            $user->profile->is_verified = $validated['is_verified'];
            $user->profile->save();
        }

        return back()->with('status', $user->profile?->is_verified ? 'User verified successfully.' : 'User verification removed.');
    }

    public function updateStatus(Request $request, User $user)
    {
        $validated = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $user->is_active = $validated['is_active'];
        $user->save();

        $status = $validated['is_active'] ? 'enabled' : 'disabled';
        return back()->with('status', "User account {$status} successfully.");
    }

    public function assignRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|string|exists:roles,name',
        ]);

        $user->syncRoles([$validated['role']]);

        return back()->with('status', 'User role updated successfully.');
    }

    public function updateProfessionalRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'professional_role_id' => ['required', 'exists:professional_roles,id'],
        ]);

        $user->professional_role_id = $validated['professional_role_id'];
        $user->save();

        return back()->with('status', 'Professional role updated successfully.');
    }

    public function destroy(User $user)
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Prevent deletion of last admin
        if ($user->hasRole('admin')) {
            $adminCount = User::role('admin')->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Cannot delete the last admin user.');
            }
        }

        $userName = $user->name;
        
        // Delete the user (will trigger model event to clean up files)
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('status', "User '{$userName}' deleted successfully.");
    }

    /**
     * Show the form for editing the user
     */
    public function edit(User $user)
    {
        $user->load('roles', 'profile', 'clinics', 'specialties');
        $roles = \Spatie\Permission\Models\Role::all();
        $allClinics = Clinic::with('subscription.plan', 'country')->orderBy('name')->get();
        $allSpecialties = Specialty::orderBy('name')->get();
        
        return view('admin.users.edit', compact('user', 'roles', 'allClinics', 'allSpecialties'));
    }

    /**
     * Update the user's profile
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'display_name' => ['nullable', 'string', 'max:255'],
            'designation' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:70'],
            'certifications' => ['nullable', 'string'],
            'personal_phone' => ['nullable', 'string', 'max:20'],
            'business_phone' => ['nullable', 'string', 'max:20'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'intro_video_url' => ['nullable', 'url', 'max:255'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'clinics' => ['nullable', 'array'],
            'clinics.*' => ['exists:clinics,id'],
            'specialties' => ['nullable', 'array'],
            'specialties.*' => ['exists:specialties,id'],
        ]);

        // Update basic user info
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Prepare profile data
        $profileData = [
            'display_name' => $validated['display_name'] ?? null,
            'designation' => $validated['designation'] ?? null,
            'experience_years' => $validated['experience_years'] ?? null,
            'certifications' => $validated['certifications'] ?? null,
            'personal_phone' => $validated['personal_phone'] ?? null,
            'business_phone' => $validated['business_phone'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'facebook_url' => $validated['facebook_url'] ?? null,
            'instagram_url' => $validated['instagram_url'] ?? null,
            'youtube_url' => $validated['youtube_url'] ?? null,
            'intro_video_url' => $validated['intro_video_url'] ?? null,
        ];

        // Handle profile picture upload if present
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $disk = 'public';

            // Delete old profile pictures if they exist
            $profile = $user->profile;
            if ($profile && $profile->profile_picture) {
                Storage::disk($disk)->delete($profile->profile_picture);
            }
            if ($profile && $profile->profile_picture_thumb) {
                Storage::disk($disk)->delete($profile->profile_picture_thumb);
            }

            // Generate resized main image (800x800 max, maintaining aspect ratio) and store
            try {
                $manager = new ImageManager(new Driver());
                $filename = uniqid() . '_' . time() . '.jpg';
                
                // Main image - scale down to max 800x800
                $image = $manager->read($file->getRealPath());
                $image->scale(width: 800, height: 800);
                $path = 'profiles/main/' . $filename;
                Storage::disk($disk)->put($path, (string) $image->toJpeg(quality: 85));

                // Generate thumbnail (256x256, cover fit)
                $thumbImage = $manager->read($file->getRealPath());
                $thumbImage->cover(256, 256);
                $thumbPath = 'profiles/thumbs/' . $filename;
                Storage::disk($disk)->put($thumbPath, (string) $thumbImage->toJpeg(quality: 80));

                $profileData['profile_picture'] = $path;
                $profileData['profile_picture_thumb'] = $thumbPath;
            } catch (\Throwable $e) {
                // If image processing fails, log error and fallback to storing the file as-is
                \Log::error('Profile picture resize failed: ' . $e->getMessage());
                $path = $file->store('profiles/main', $disk);
                $thumbPath = $path;
                $profileData['profile_picture'] = $path;
                $profileData['profile_picture_thumb'] = $thumbPath;
            }
        }

        // Update profile
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );

        // Sync clinics - Admin can bypass subscription limits
        if ($request->has('clinics')) {
            $user->clinics()->sync($validated['clinics'] ?? []);
        }

        // Sync specialties
        if ($request->has('specialties')) {
            $user->specialties()->sync($validated['specialties'] ?? []);
        }

        return redirect()->route('admin.users.show', $user)
            ->with('status', 'User profile updated successfully.');
    }

    /**
     * Remove a user from a specific clinic
     */
    public function detachClinic(User $user, Clinic $clinic)
    {
        if (!$user->clinics->contains($clinic->id)) {
            return back()->with('error', 'User is not affiliated with this clinic.');
        }

        $user->clinics()->detach($clinic->id);

        return back()->with('status', "User removed from {$clinic->name} successfully.");
    }

    /**
     * Add a user to a specific clinic
     */
    public function attachClinic(Request $request, User $user)
    {
        $validated = $request->validate([
            'clinic_id' => ['required', 'exists:clinics,id'],
        ]);

        $clinic = Clinic::findOrFail($validated['clinic_id']);

        // Check if already attached
        if ($user->clinics->contains($clinic->id)) {
            return back()->with('error', 'User is already affiliated with this clinic.');
        }

        // Admin can bypass subscription limits, but we'll show a warning
        if (!$clinic->canAddStaff()) {
            return back()->with('warning', "Warning: {$clinic->name} has reached its staff limit ({$clinic->subscription->plan->max_staff}). User added anyway (admin override).");
        }

        $user->clinics()->attach($clinic->id);

        return back()->with('status', "User added to {$clinic->name} successfully.");
    }

    /**
     * Remove a user from a specific specialty
     */
    public function detachSpecialty(User $user, Specialty $specialty)
    {
        if (!$user->specialties->contains($specialty->id)) {
            return back()->with('error', 'User does not have this specialty.');
        }

        $user->specialties()->detach($specialty->id);

        return back()->with('status', "Specialty '{$specialty->name}' removed successfully.");
    }

    /**
     * Add a user to a specific specialty
     */
    public function attachSpecialty(Request $request, User $user)
    {
        $validated = $request->validate([
            'specialty_id' => ['required', 'exists:specialties,id'],
        ]);

        $specialty = Specialty::findOrFail($validated['specialty_id']);

        // Check if already attached
        if ($user->specialties->contains($specialty->id)) {
            return back()->with('error', 'User already has this specialty.');
        }

        $user->specialties()->attach($specialty->id);

        return back()->with('status', "Specialty '{$specialty->name}' added successfully.");
    }
}
