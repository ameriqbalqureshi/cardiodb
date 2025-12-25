<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Connection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedController extends Controller
{
    public function index()
    {
        $this->authorize('view posts');

        $user = Auth::user();
        
        // Get IDs of connected users
        $connectionIds = Connection::where(function ($query) use ($user) {
            $query->where('requester_id', $user->id)
                  ->orWhere('recipient_id', $user->id);
        })->where('status', 'accepted')
        ->get()
        ->map(function ($conn) use ($user) {
            return $conn->requester_id === $user->id ? $conn->recipient_id : $conn->requester_id;
        })->toArray();

        // Add own user ID
        $connectionIds[] = $user->id;

        // Get posts:
        // 1. Public posts from all users (removed verification requirement for now)
        // 2. Connection-only posts from my connections
        // 3. My own posts (all visibility)
        $posts = Post::where(function ($query) use ($connectionIds, $user) {
            // Public posts from all users
            $query->where('visibility', 'public');
        })->orWhere(function ($query) use ($connectionIds) {
            // Connection-only posts from my network
            $query->where('visibility', 'connections')
                  ->whereIn('user_id', $connectionIds);
        })
        ->with([
            'user.profile',
            'reactions.user',
            'comments.user.profile',
            'comments.replies.user.profile'
        ])
        ->latest()
        ->paginate(15);

        return view('feed.index', compact('posts'));
    }

    public function show(Post $post)
    {
        $this->authorize('view posts');

        $user = Auth::user();

        // Check visibility permissions
        if ($post->visibility === 'connections') {
            if ($post->user_id !== $user->id && !$user->isConnectedWith($post->user)) {
                abort(403, 'This post is only visible to connections');
            }
        }

        $post->load([
            'user.profile',
            'reactions.user',
            'comments.user.profile',
            'comments.replies.user.profile'
        ]);

        return view('feed.show', compact('post'));
    }
}

