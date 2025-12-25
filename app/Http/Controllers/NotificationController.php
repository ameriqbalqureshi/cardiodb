<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()
            ->notifications()
            ->latest()
            ->paginate(20);

        // Load the related users for each notification
        foreach ($notifications as $notification) {
            $userId = null;
            
            // Check different possible keys for user ID based on notification type
            if (isset($notification->data['requester_id'])) {
                $userId = $notification->data['requester_id'];
            } elseif (isset($notification->data['reactor_id'])) {
                $userId = $notification->data['reactor_id'];
            } elseif (isset($notification->data['commenter_id'])) {
                $userId = $notification->data['commenter_id'];
            } elseif (isset($notification->data['user_id'])) {
                $userId = $notification->data['user_id'];
            }
            
            if ($userId) {
                $notification->relatedUser = \App\Models\User::with('profile')->find($userId);
            }
        }

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->markAsRead();

        return response()->json(['status' => 'marked-as-read']);
    }

    public function markAllAsRead(Request $request)
    {
        Auth::user()->notifications()->unread()->update(['read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => 'All notifications marked as read']);
        }

        return redirect()->back()->with('status', 'all-notifications-marked-as-read');
    }

    public function unreadCount()
    {
        $count = Auth::user()->notifications()->unread()->count();

        return response()->json(['count' => $count]);
    }
}

