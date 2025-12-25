<?php

namespace App\Http\Controllers;

use App\Models\AdminBroadcast;
use App\Models\ProfessionalRole;
use App\Models\User;
use App\Notifications\AdminBroadcastNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminBroadcastController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    // List all broadcasts
    public function index()
    {
        $broadcasts = AdminBroadcast::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.broadcasts.index', compact('broadcasts'));
    }

    // Show create form
    public function create()
    {
        $professionalRoles = ProfessionalRole::active()->ordered()->get();
        $users = User::orderBy('name')->get();
        return view('admin.broadcasts.create', compact('professionalRoles', 'users'));
    }

    // Store and send broadcast
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'recipient_type' => 'required|in:all,role,user',
            'role_ids' => 'required_if:recipient_type,role|array',
            'role_ids.*' => 'exists:professional_roles,id',
            'user_id' => 'required_if:recipient_type,user|nullable|exists:users,id',
        ]);

        // Create broadcast record
        $recipientCriteria = null;
        if ($request->recipient_type === 'role') {
            $recipientCriteria = ['role_ids' => $request->role_ids];
        } elseif ($request->recipient_type === 'user') {
            $recipientCriteria = ['user_id' => $request->user_id];
        }

        $broadcast = AdminBroadcast::create([
            'user_id' => auth()->id(),
            'subject' => $request->subject,
            'message' => $request->message,
            'recipient_type' => $request->recipient_type,
            'recipient_criteria' => $recipientCriteria,
        ]);

        // Send emails
        $this->sendBroadcast($broadcast);

        return redirect()->route('admin.broadcasts.index')
            ->with('success', "Broadcast sent to {$broadcast->sent_count} users. {$broadcast->failed_count} failed.");
    }

    // Show edit form
    public function edit(AdminBroadcast $broadcast)
    {
        $professionalRoles = ProfessionalRole::active()->ordered()->get();
        $users = User::orderBy('name')->get();
        return view('admin.broadcasts.edit', compact('broadcast', 'professionalRoles', 'users'));
    }

    // Update and optionally resend
    public function update(Request $request, AdminBroadcast $broadcast)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'recipient_type' => 'required|in:all,role,user',
            'role_ids' => 'required_if:recipient_type,role|array',
            'role_ids.*' => 'exists:professional_roles,id',
            'user_id' => 'required_if:recipient_type,user|nullable|exists:users,id',
            'resend' => 'boolean',
        ]);

        // Update broadcast
        $recipientCriteria = null;
        if ($request->recipient_type === 'role') {
            $recipientCriteria = ['role_ids' => $request->role_ids];
        } elseif ($request->recipient_type === 'user') {
            $recipientCriteria = ['user_id' => $request->user_id];
        }

        $broadcast->update([
            'subject' => $request->subject,
            'message' => $request->message,
            'recipient_type' => $request->recipient_type,
            'recipient_criteria' => $recipientCriteria,
        ]);

        // Resend if requested
        if ($request->boolean('resend')) {
            $this->sendBroadcast($broadcast);
            return redirect()->route('admin.broadcasts.index')
                ->with('success', "Broadcast updated and resent to {$broadcast->sent_count} users. {$broadcast->failed_count} failed.");
        }

        return redirect()->route('admin.broadcasts.index')
            ->with('success', 'Broadcast updated successfully.');
    }

    // Delete broadcast
    public function destroy(AdminBroadcast $broadcast)
    {
        $broadcast->delete();
        return redirect()->route('admin.broadcasts.index')
            ->with('success', 'Broadcast deleted successfully.');
    }

    // Resend existing broadcast
    public function resend(AdminBroadcast $broadcast)
    {
        $this->sendBroadcast($broadcast);
        
        return redirect()->route('admin.broadcasts.index')
            ->with('success', "Broadcast resent to {$broadcast->sent_count} users. {$broadcast->failed_count} failed.");
    }

    // Helper method to send broadcast
    private function sendBroadcast(AdminBroadcast $broadcast)
    {
        // Get recipients based on criteria
        $query = User::query();

        if ($broadcast->recipient_type === 'role' && $broadcast->recipient_criteria) {
            $roleIds = $broadcast->recipient_criteria['role_ids'] ?? [];
            $query->whereIn('professional_role_id', $roleIds);
        } elseif ($broadcast->recipient_type === 'user' && $broadcast->recipient_criteria) {
            $userId = $broadcast->recipient_criteria['user_id'] ?? null;
            if ($userId) {
                $query->where('id', $userId);
            }
        }

        $recipients = $query->get();
        
        $sentCount = 0;
        $failedCount = 0;

        foreach ($recipients as $recipient) {
            try {
                $recipient->notify(new AdminBroadcastNotification($broadcast));
                $sentCount++;
            } catch (\Exception $e) {
                $failedCount++;
                Log::warning('Failed to send broadcast email: ' . $e->getMessage(), [
                    'broadcast_id' => $broadcast->id,
                    'recipient_id' => $recipient->id,
                    'recipient_email' => $recipient->email,
                ]);
            }
        }

        // Update broadcast record
        $broadcast->update([
            'sent_count' => $sentCount,
            'failed_count' => $failedCount,
            'sent_at' => now(),
        ]);
    }
}
