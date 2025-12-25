<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    public function index()
    {
        $profiles = Profile::where('verification_status', 'pending')->with('user')->paginate(20);
        return view('admin.verifications.index', compact('profiles'));
    }

    public function show(Profile $profile)
    {
        return view('admin.verifications.show', compact('profile'));
    }

    public function approve(Request $request, Profile $profile)
    {
        $profile->is_verified = true;
        $profile->verification_status = 'approved';
        $profile->verification_notes = $request->input('notes');
        $profile->save();

        // Create notification for the surgeon
        Notification::create([
            'user_id' => $profile->user_id,
            'type' => 'verification_approved',
            'message' => 'Your verification request has been approved',
            'data' => [
                'notes' => $request->input('notes'),
            ],
        ]);

        return redirect()->route('admin.verifications.index')->with('status', 'verification-approved');
    }

    public function reject(Request $request, Profile $profile)
    {
        $profile->is_verified = false;
        $profile->verification_status = 'rejected';
        $profile->verification_notes = $request->input('notes');
        $profile->save();

        // Create notification for the surgeon
        Notification::create([
            'user_id' => $profile->user_id,
            'type' => 'verification_rejected',
            'message' => 'Your verification request has been rejected',
            'data' => [
                'notes' => $request->input('notes'),
                'reason' => $request->input('notes'),
            ],
        ]);

        return redirect()->route('admin.verifications.index')->with('status', 'verification-rejected');
    }
}
