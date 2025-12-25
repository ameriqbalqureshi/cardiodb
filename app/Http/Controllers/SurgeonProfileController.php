<?php

namespace App\Http\Controllers;

use App\Http\Requests\SurgeonProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Clinic;
use App\Models\Specialty;
use App\Models\User;
use App\Http\Requests\VerificationRequest;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

class SurgeonProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        
        // Create profile if it doesn't exist
        if (!$user->profile) {
            $user->profile()->create([
                'display_name' => $user->name,
            ]);
        }
        
        $profile = $user->profile ?? $user->profile()->create([]);
        $clinics = Clinic::orderBy('name')->get();
        $specialties = Specialty::orderBy('name')->get();

        return view('surgeon.profile.edit', compact('user', 'profile', 'clinics', 'specialties'));
    }

    public function update(SurgeonProfileRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        // Update user's professional role
        if (isset($data['professional_role_id'])) {
            $user->professional_role_id = $data['professional_role_id'];
            $user->save();
            unset($data['professional_role_id']); // Remove from profile data
        }

        // handle profile picture upload if present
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

            // generate resized main image (800x800 max, maintaining aspect ratio) and store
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
            } catch (\Throwable $e) {
                // if image processing fails, log error and fallback to storing the file as-is
                \Log::error('Profile picture resize failed: ' . $e->getMessage());
                $path = $file->store('profiles/main', $disk);
                $thumbPath = $path;
            }

            $data['profile_picture'] = $path;
            $data['profile_picture_thumb'] = $thumbPath;
        }

        $profile = $user->profile ?? $user->profile()->create([]);
        $profile->fill($data);
        $profile->save();

        // Update profile score
        $profile->updateProfileScore();

        // sync many-to-many relationships
        if (isset($data['clinic_ids'])) {
            // Check subscription limits for each clinic
            $currentClinicIds = $user->clinics->pluck('id')->toArray();
            $newClinicIds = $data['clinic_ids'];
            $addedClinicIds = array_diff($newClinicIds, $currentClinicIds);
            
            // Check limits for newly added clinics
            foreach ($addedClinicIds as $clinicId) {
                $clinic = Clinic::find($clinicId);
                
                if ($clinic && !$clinic->canAddStaff()) {
                    $subscription = $clinic->activeSubscription;
                    $plan = $subscription ? $subscription->plan : null;
                    $limit = $plan ? $plan->max_staff : 0;
                    
                    return back()->with('error', "Cannot join {$clinic->name}. This clinic has reached its staff limit ({$limit} members). Please contact the clinic administrator to upgrade their subscription plan.");
                }
            }
            
            $user->clinics()->sync($data['clinic_ids']);
        }

        if (isset($data['specialty_ids'])) {
            $user->specialties()->sync($data['specialty_ids']);
        }

        return redirect()->route('surgeon.profile.edit')->with('status', 'profile-updated');
    }

    public function requestVerification(VerificationRequest $request)
    {
        $user = $request->user();
        $profile = $user->profile ?? $user->profile()->create([]);

        $data = [];
        if ($request->hasFile('evidence')) {
            $path = $request->file('evidence')->store('profiles/evidence', 'public');
            $data['verification_evidence'] = $path;
        }

        $data['verification_requested_at'] = now();
        $data['verification_status'] = 'pending';
        if ($request->filled('note')) {
            $data['verification_notes'] = $request->input('note');
        }

        $profile->fill($data);
        $profile->save();

        return redirect()->route('surgeon.profile.edit')->with('status', 'verification-requested');
    }

    public function show(Request $request, ?User $user = null)
    {
        // If no user specified, show authenticated user's profile
        $user = $user ?? $request->user();
        $profile = $user->profile;
        
        // Increment view count if viewing someone else's profile
        if ($user->id !== Auth::id() && $profile) {
            $profile->incrementViews();
        }
        
        // Get user's contributed documents
        $documents = $user->documents()
            ->where('is_approved', true)
            ->with('categories')
            ->latest()
            ->take(6)
            ->get();
        
        return view('surgeon.profile.show', compact('user', 'profile', 'documents'));
    }
}
