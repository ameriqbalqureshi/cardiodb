<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\User;
use App\Notifications\NewLeadNotification;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except('store');
    }

    // Show all leads for authenticated user
    public function index()
    {
        $leads = Lead::where('user_id', auth()->id())
            ->orderBy('read_at', 'asc')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('leads.index', compact('leads'));
    }

    // Show individual lead
    public function show(Lead $lead)
    {
        // Authorize - user can only view their own leads
        if ($lead->user_id !== auth()->id()) {
            abort(403);
        }

        // Mark as read
        $lead->markAsRead();

        return view('leads.show', compact('lead'));
    }

    // Store new lead (public - no auth required)
    public function store(Request $request, User $user)
    {
        $request->validate([
            'visitor_name' => 'required|string|max:255',
            'visitor_email' => 'required|email|max:255',
            'visitor_phone' => 'nullable|string|max:20',
            'message' => 'required|string|max:5000',
        ]);

        $lead = Lead::create([
            'user_id' => $user->id,
            'visitor_name' => $request->visitor_name,
            'visitor_email' => $request->visitor_email,
            'visitor_phone' => $request->visitor_phone,
            'message' => $request->message,
        ]);

        // Send email notification to user
        try {
            $user->notify(new NewLeadNotification($lead));
        } catch (\Exception $e) {
            // Log error but don't fail the request
            \Log::error('Failed to send lead notification: ' . $e->getMessage());
        }

        return back()->with('success', 'Thank you! Your inquiry has been sent successfully.');
    }

    // Mark lead as read
    public function markAsRead(Lead $lead)
    {
        if ($lead->user_id !== auth()->id()) {
            abort(403);
        }

        $lead->markAsRead();

        return back()->with('success', 'Lead marked as read.');
    }

    // Get unread leads count (for navigation badge)
    public function unreadCount()
    {
        $count = Lead::where('user_id', auth()->id())
            ->unread()
            ->count();

        return response()->json(['count' => $count]);
    }

    // Reply to lead via email
    public function reply(Request $request, Lead $lead)
    {
        if ($lead->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'reply_message' => 'required|string|max:5000',
        ]);

        try {
            // Send email reply to the visitor
            \Mail::raw($request->reply_message, function ($message) use ($lead) {
                $message->to($lead->visitor_email, $lead->visitor_name)
                    ->subject('Re: Your inquiry to ' . auth()->user()->name)
                    ->from(config('mail.from.address'), auth()->user()->name)
                    ->replyTo(auth()->user()->email, auth()->user()->name);
            });

            return back()->with('success', 'Your reply has been sent successfully to ' . $lead->visitor_email);
        } catch (\Exception $e) {
            \Log::error('Failed to send lead reply: ' . $e->getMessage());
            return back()->with('error', 'Failed to send email. Please try again or contact the visitor directly.');
        }
    }

    // Delete lead
    public function destroy(Lead $lead)
    {
        if ($lead->user_id !== auth()->id()) {
            abort(403);
        }

        $lead->delete();

        return back()->with('success', 'Lead deleted successfully.');
    }
}
