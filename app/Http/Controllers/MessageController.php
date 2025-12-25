<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Notifications\NewMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Show inbox - list of conversations
    public function index()
    {
        $user = auth()->user();
        
        // Get all users the current user has messaged with
        $conversations = DB::table('messages')
            ->selectRaw('CASE 
                    WHEN sender_id = ? THEN receiver_id 
                    ELSE sender_id 
                END as other_user_id', [$user->id])
            ->selectRaw('MAX(created_at) as last_message_at')
            ->selectRaw('SUM(CASE WHEN receiver_id = ? AND read_at IS NULL THEN 1 ELSE 0 END) as unread_count', [$user->id])
            ->where(function($query) use ($user) {
                $query->where('sender_id', $user->id)
                      ->orWhere('receiver_id', $user->id);
            })
            ->groupBy('other_user_id')
            ->orderBy('last_message_at', 'desc')
            ->get();

        // Load user details for each conversation
        $conversationUsers = User::with(['profile', 'professionalRole'])
            ->whereIn('id', $conversations->pluck('other_user_id'))
            ->get()
            ->keyBy('id');

        $conversations = $conversations->map(function ($conversation) use ($conversationUsers) {
            $conversation->user = $conversationUsers->get($conversation->other_user_id);
            return $conversation;
        })->filter(function ($conversation) {
            return $conversation->user !== null;
        });

        return view('messages.index', compact('conversations'));
    }

    // Show conversation with a specific user
    public function show(User $user)
    {
        // Eager load professionalRole
        $user->load('professionalRole');
        
        if ($user->id === auth()->id()) {
            return redirect()->route('messages.index')
                ->with('error', 'You cannot message yourself.');
        }

        $messages = Message::where(function ($query) use ($user) {
            $query->where('sender_id', auth()->id())
                  ->where('receiver_id', $user->id);
        })->orWhere(function ($query) use ($user) {
            $query->where('sender_id', $user->id)
                  ->where('receiver_id', auth()->id());
        })
        ->with(['sender.profile', 'receiver.profile'])
        ->orderBy('created_at', 'asc')
        ->get();

        // Mark messages as read
        Message::where('receiver_id', auth()->id())
               ->where('sender_id', $user->id)
               ->whereNull('read_at')
               ->update(['read_at' => now()]);

        return view('messages.show', compact('user', 'messages'));
    }

    // Send a message
    public function store(Request $request, User $user)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot message yourself.');
        }

        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $user->id,
            'message' => $request->message,
        ]);

        // Send email notification to receiver (fail silently if email has issues)
        try {
            $user->notify(new NewMessageNotification($message, auth()->user()));
        } catch (\Exception $e) {
            // Log the error but don't stop the message from being sent
            \Log::warning('Failed to send message notification email: ' . $e->getMessage(), [
                'receiver_id' => $user->id,
                'receiver_email' => $user->email,
            ]);
        }

        return back()->with('success', 'Message sent successfully!');
    }

    // Get unread message count
    public function unreadCount()
    {
        $count = Message::where('receiver_id', auth()->id())
                       ->whereNull('read_at')
                       ->count();

        return response()->json(['count' => $count]);
    }

    // Delete a message
    public function destroy(Message $message)
    {
        if ($message->sender_id !== auth()->id() && $message->receiver_id !== auth()->id()) {
            abort(403);
        }

        $message->delete();

        return back()->with('success', 'Message deleted.');
    }
}
