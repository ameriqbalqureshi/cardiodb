<?php

namespace App\Http\Controllers;

use App\Models\Connection;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConnectionController extends Controller
{
    public function index()
    {
        $this->authorize('view connections');

        $user = Auth::user();
        
        // Get all accepted connections
        $connections = $user->connections();
        
        // Get pending received requests
        $pendingRequests = Connection::where('recipient_id', $user->id)
            ->where('status', 'pending')
            ->with('requester.profile')
            ->latest()
            ->get();
        
        // Get pending sent requests
        $sentRequests = Connection::where('requester_id', $user->id)
            ->where('status', 'pending')
            ->with('recipient.profile')
            ->latest()
            ->get();

        return view('network.index', compact('connections', 'pendingRequests', 'sentRequests'));
    }

    public function sendRequest(User $user)
    {
        $this->authorize('send connection requests');

        if (Auth::id() === $user->id) {
            return redirect()->back()->with('error', 'Cannot connect with yourself');
        }

        // Check if already connected or request exists
        $existing = Connection::where(function ($query) use ($user) {
            $query->where('requester_id', Auth::id())
                  ->where('recipient_id', $user->id);
        })->orWhere(function ($query) use ($user) {
            $query->where('requester_id', $user->id)
                  ->where('recipient_id', Auth::id());
        })->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Connection already exists');
        }

        Connection::create([
            'requester_id' => Auth::id(),
            'recipient_id' => $user->id,
            'status' => 'pending',
        ]);

        // Create notification
        Notification::create([
            'user_id' => $user->id,
            'type' => 'connection_request',
            'message' => Auth::user()->name . ' sent you a connection request',
            'data' => [
                'requester_id' => Auth::id(),
            ],
        ]);

        return redirect()->back()->with('status', 'connection-request-sent');
    }

    public function accept(Connection $connection)
    {
        if ($connection->recipient_id !== Auth::id()) {
            abort(403);
        }

        $this->authorize('manage own connections');

        $connection->accept();

        // Create notification
        Notification::create([
            'user_id' => $connection->requester_id,
            'type' => 'connection_accepted',
            'message' => Auth::user()->name . ' accepted your connection request',
            'data' => [
                'acceptor_id' => Auth::id(),
            ],
        ]);

        return redirect()->back()->with('status', 'connection-accepted');
    }

    public function decline(Connection $connection)
    {
        if ($connection->recipient_id !== Auth::id()) {
            abort(403);
        }

        $this->authorize('manage own connections');

        $connection->decline();

        return redirect()->back()->with('status', 'connection-declined');
    }

    public function remove(Connection $connection)
    {
        // Allow both parties to remove connection
        if ($connection->requester_id !== Auth::id() && $connection->recipient_id !== Auth::id()) {
            abort(403);
        }

        $this->authorize('manage own connections');

        $connection->delete();

        return redirect()->back()->with('status', 'connection-removed');
    }

    public function suggestions(Request $request)
    {
        $this->authorize('view connections');

        $user = Auth::user();
        $user->load('profile', 'clinics', 'specialties'); // Eager load user's profile, specialties, and clinics
        $search = $request->input('search');
        
        // Get IDs of already connected users
        $connectedIds = Connection::where(function ($query) use ($user) {
            $query->where('requester_id', $user->id)
                  ->orWhere('recipient_id', $user->id);
        })->where('status', '!=', 'declined')
        ->get()
        ->map(function ($conn) use ($user) {
            return $conn->requester_id === $user->id ? $conn->recipient_id : $conn->requester_id;
        })->toArray();

        // Get user's specialty and clinic IDs for matching
        $userSpecialtyIds = ($user->profile && $user->profile->specialties) ? $user->profile->specialties->pluck('id')->toArray() : [];
        $userClinicId = $user->clinics->first()?->id;

        // Build base query
        $query = User::where('id', '!=', $user->id)
            ->whereNotIn('id', $connectedIds)
            ->whereHas('roles', function ($q) {
                $q->where('name', 'user');
            })
            ->with(['profile.country', 'clinics', 'specialties']);

        // Apply search filter if provided
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('profile', function ($pq) use ($search) {
                      $pq->where('display_name', 'like', "%{$search}%")
                         ->orWhere('designation', 'like', "%{$search}%")
                         ->orWhere('about', 'like', "%{$search}%")
                         ->orWhere('city', 'like', "%{$search}%")
                         ->orWhere('state', 'like', "%{$search}%");
                  })
                  ->orWhereHas('profile.country', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Get all matching users
        $allUsers = $query->get();

        // Score and sort users by relevance
        $scoredUsers = $allUsers->map(function ($suggestedUser) use ($userSpecialtyIds, $userClinicId) {
            $score = 0;
            
            // Base score for verified users
            if ($suggestedUser->profile && $suggestedUser->profile->is_verified) {
                $score += 10;
            }
            
            // Same clinic gets highest priority
            $suggestedUserClinicId = $suggestedUser->clinics->first()?->id;
            if ($userClinicId && $suggestedUserClinicId && $suggestedUserClinicId === $userClinicId) {
                $score += 20;
            }
            
            // Matching specialties
            if ($suggestedUser->profile && count($userSpecialtyIds) > 0) {
                $suggestedSpecialtyIds = $suggestedUser->profile->specialties->pluck('id')->toArray();
                $matchingSpecialties = count(array_intersect($userSpecialtyIds, $suggestedSpecialtyIds));
                $score += $matchingSpecialties * 15;
            }
            
            // Bonus for complete profiles
            if ($suggestedUser->profile && $suggestedUser->profile->about) {
                $score += 5;
            }
            
            $suggestedUser->relevance_score = $score;
            return $suggestedUser;
        })->sortByDesc('relevance_score')->take(20);

        $suggestions = $scoredUsers->values();

        return view('network.suggestions', compact('suggestions', 'search'));
    }

    public function byRole(string $role)
    {
        $this->authorize('view connections');

        // Find the role
        $professionalRole = \App\Models\ProfessionalRole::where('slug', $role)->firstOrFail();
        
        // Get all users with this role
        $users = User::where('professional_role_id', $professionalRole->id)
            ->where('is_active', true)
            ->where('id', '!=', Auth::id())
            ->with(['profile', 'clinics', 'specialties'])
            ->orderBy('name')
            ->paginate(24);

        return view('network.by-role', compact('users', 'role', 'professionalRole'));
    }
}


