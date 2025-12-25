<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClinicRequest;
use App\Models\Clinic;
use App\Models\ClinicPhoto;
use App\Models\Country;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ClinicController extends Controller
{
    public function index()
    {
        $clinics = Clinic::with(['country', 'activeSubscription.plan'])->withCount('users')->orderBy('name')->paginate(20);
        return view('admin.clinics.index', compact('clinics'));
    }

    public function create()
    {
        $countries = Country::active()->orderBy('name')->get();
        $services = Service::active()->ordered()->get();
        return view('admin.clinics.create', compact('countries', 'services'));
    }

    public function store(ClinicRequest $request)
    {
        $data = $request->validated();
        
        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            
            // Resize clinic picture to 800px wide (maintaining aspect ratio)
            try {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($file->getRealPath());
                $image->scale(width: 800);
                
                $filename = 'clinic_' . uniqid() . '_' . time() . '.jpg';
                $path = 'clinics/' . $filename;
                Storage::disk('public')->put($path, (string) $image->toJpeg(quality: 85));
                $data['picture'] = $path;
            } catch (\Throwable $e) {
                // Fallback to direct storage if processing fails
                \Log::error('Clinic picture resize failed: ' . $e->getMessage());
                $data['picture'] = $file->store('clinics', 'public');
            }
        }
        
        $clinic = Clinic::create($data);
        
        if ($request->has('services')) {
            $clinic->services()->sync($request->services);
        }
        
        return redirect()->route('admin.clinics.index')->with('status', 'clinic-created');
    }

    public function edit(Clinic $clinic)
    {
        $countries = Country::active()->orderBy('name')->get();
        $services = Service::active()->ordered()->get();
        return view('admin.clinics.edit', compact('clinic', 'countries', 'services'));
    }

    public function update(ClinicRequest $request, Clinic $clinic)
    {
        $data = $request->validated();
        
        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            
            // Delete old picture if exists
            if ($clinic->picture) {
                Storage::disk('public')->delete($clinic->picture);
            }
            
            // Resize clinic picture to 800px wide (maintaining aspect ratio)
            try {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($file->getRealPath());
                $image->scale(width: 800);
                
                $filename = 'clinic_' . uniqid() . '_' . time() . '.jpg';
                $path = 'clinics/' . $filename;
                Storage::disk('public')->put($path, (string) $image->toJpeg(quality: 85));
                $data['picture'] = $path;
            } catch (\Throwable $e) {
                // Fallback to direct storage if processing fails
                \Log::error('Clinic picture resize failed: ' . $e->getMessage());
                $data['picture'] = $file->store('clinics', 'public');
            }
        }
        
        $clinic->update($data);
        
        if ($request->has('services')) {
            $selectedServices = $request->services;
            
            // Check subscription limits
            if (!$clinic->hasActiveSubscription()) {
                return back()->with('error', 'This clinic needs an active subscription to add services.');
            }
            
            $subscription = $clinic->activeSubscription;
            $maxServices = $subscription->plan->max_services;
            
            // If there's a limit, enforce it
            if ($maxServices !== null && count($selectedServices) > $maxServices) {
                return back()->with('error', "This clinic's subscription plan allows only {$maxServices} services.");
            }
            
            $clinic->services()->sync($selectedServices);
        } else {
            $clinic->services()->sync([]);
        }
        
        return redirect()->route('admin.clinics.index')->with('status', 'clinic-updated');
    }

    public function destroy(Clinic $clinic)
    {
        // Photos and files will be automatically deleted via model's boot method
        $clinic->delete();
        return redirect()->route('admin.clinics.index')->with('status', 'clinic-deleted');
    }

    /**
     * Show the photo gallery management page
     */
    public function gallery(Clinic $clinic)
    {
        $clinic->load(['photos', 'subscription.plan']);
        return view('admin.clinics.gallery', compact('clinic'));
    }

    /**
     * Upload new photos to the gallery
     */
    public function uploadPhotos(Request $request, Clinic $clinic)
    {
        $request->validate([
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:5120'], // 5MB max
        ]);

        // Check subscription limits
        if (!$clinic->canAddPhotos()) {
            $subscription = $clinic->subscription;
            $maxPhotos = $subscription?->plan->max_photos ?? 0;
            $currentCount = $clinic->photos()->count();
            
            return back()->with('error', "Photo limit reached. Current: {$currentCount}, Maximum: {$maxPhotos}. Please upgrade your subscription plan.");
        }

        $subscription = $clinic->subscription;
        $maxPhotos = $subscription?->plan->max_photos;
        $currentCount = $clinic->photos()->count();
        
        $uploaded = 0;
        $nextOrder = $clinic->photos()->max('order') + 1;

        foreach ($request->file('photos') as $photo) {
            // Check if we've reached the limit
            if ($maxPhotos !== null && ($currentCount + $uploaded) >= $maxPhotos) {
                return back()->with('warning', "Uploaded {$uploaded} photos. Limit of {$maxPhotos} reached.");
            }

            // Resize gallery photos to 1024px wide (maintaining aspect ratio)
            try {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($photo->getRealPath());
                $image->scale(width: 1024);
                
                $filename = 'gallery_' . uniqid() . '_' . time() . '.jpg';
                $path = 'clinics/gallery/' . $filename;
                Storage::disk('public')->put($path, (string) $image->toJpeg(quality: 85));
            } catch (\Throwable $e) {
                // Fallback to direct storage if processing fails
                \Log::error('Gallery photo resize failed: ' . $e->getMessage());
                $path = $photo->store('clinics/gallery', 'public');
            }
            
            $clinic->photos()->create([
                'photo_path' => $path,
                'order' => $nextOrder++,
                'is_primary' => $clinic->photos()->count() === 0, // First photo is primary
            ]);

            $uploaded++;
        }

        return back()->with('status', "{$uploaded} photo(s) uploaded successfully.");
    }

    /**
     * Update photo details (caption, order, primary)
     */
    public function updatePhoto(Request $request, Clinic $clinic, ClinicPhoto $photo)
    {
        if ($photo->clinic_id !== $clinic->id) {
            abort(404);
        }

        $validated = $request->validate([
            'caption' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        // If setting as primary, unset other primary photos
        if (isset($validated['is_primary']) && $validated['is_primary']) {
            $clinic->photos()->where('id', '!=', $photo->id)->update(['is_primary' => false]);
        }

        $photo->update($validated);

        return back()->with('status', 'Photo updated successfully.');
    }

    /**
     * Delete a photo from the gallery
     */
    public function deletePhoto(Clinic $clinic, ClinicPhoto $photo)
    {
        if ($photo->clinic_id !== $clinic->id) {
            abort(404);
        }

        $wasPrimary = $photo->is_primary;
        $photo->delete();

        // If deleted photo was primary, set the first remaining photo as primary
        if ($wasPrimary) {
            $clinic->photos()->orderBy('order')->first()?->update(['is_primary' => true]);
        }

        return back()->with('status', 'Photo deleted successfully.');
    }

    /**
     * Reorder photos
     */
    public function reorderPhotos(Request $request, Clinic $clinic)
    {
        $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['required', 'integer', 'exists:clinic_photos,id'],
        ]);

        foreach ($request->order as $index => $photoId) {
            ClinicPhoto::where('id', $photoId)
                ->where('clinic_id', $clinic->id)
                ->update(['order' => $index]);
        }

        return response()->json(['status' => 'success']);
    }
}
