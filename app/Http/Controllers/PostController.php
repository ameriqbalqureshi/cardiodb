<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostReaction;
use App\Models\PostComment;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PostController extends Controller
{
    public function index()
    {
        $this->authorize('view posts');

        $posts = Post::where('user_id', Auth::id())
            ->with([
                'user.profile.country',
                'user.professionalRole',
                'reactions.user',
                'comments.user.profile',
                'comments.user.professionalRole'
            ])
            ->withCount(['reactions', 'comments'])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('posts.index', compact('posts'));
    }

    public function store(Request $request)
    {
        $this->authorize('create posts');

        $validated = $request->validate([
            'content' => 'required|string|max:5000',
            'post_type' => 'required|in:text,announcement,event,article',
            'visibility' => 'required|in:public,connections',
            'event_date' => 'nullable|date|after:now',
            'event_location' => 'nullable|string|max:255',
            'video_url' => 'nullable|url|max:500',
            'attachments.*' => 'nullable|image|max:5120', // 5MB max per image
        ]);

        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                // Resize post images to 1024px wide (maintaining aspect ratio)
                try {
                    $manager = new ImageManager(new Driver());
                    $image = $manager->read($file->getRealPath());
                    $image->scale(width: 1024);
                    
                    $filename = 'post_' . uniqid() . '_' . time() . '.jpg';
                    $path = 'posts/' . $filename;
                    Storage::disk('public')->put($path, (string) $image->toJpeg(quality: 85));
                } catch (\Throwable $e) {
                    // Fallback to direct storage if processing fails
                    \Log::error('Post image resize failed: ' . $e->getMessage());
                    $path = $file->store('posts', 'public');
                }
                
                $attachments[] = [
                    'type' => 'image',
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                ];
            }
        }

        $post = Post::create([
            'user_id' => Auth::id(),
            'content' => $validated['content'],
            'post_type' => $validated['post_type'],
            'visibility' => $validated['visibility'],
            'event_date' => $validated['event_date'] ?? null,
            'event_location' => $validated['event_location'] ?? null,
            'video_url' => $validated['video_url'] ?? null,
            'attachments' => $attachments,
        ]);

        return redirect()->route('feed.index')->with('status', 'post-created');
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $this->authorize('edit own posts');

        $validated = $request->validate([
            'content' => 'required|string|max:5000',
            'visibility' => 'required|in:public,connections',
        ]);

        $post->update($validated);

        return redirect()->back()->with('status', 'post-updated');
    }

    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $this->authorize('delete own posts');

        // Delete attachments
        if ($post->attachments) {
            foreach ($post->attachments as $attachment) {
                Storage::disk('public')->delete($attachment['path']);
            }
        }

        $post->delete();

        return redirect()->back()->with('status', 'post-deleted');
    }

    public function toggleReaction(Request $request, Post $post)
    {
        $this->authorize('react to posts');

        $validated = $request->validate([
            'reaction_type' => 'required|in:like,insightful,helpful,interesting',
        ]);

        $existingReaction = PostReaction::where('user_id', Auth::id())
            ->where('post_id', $post->id)
            ->first();

        if ($existingReaction) {
            if ($existingReaction->reaction_type === $validated['reaction_type']) {
                // Remove reaction if same type
                $existingReaction->delete();
                return response()->json(['status' => 'removed']);
            } else {
                // Update to new reaction type
                $existingReaction->update(['reaction_type' => $validated['reaction_type']]);
                return response()->json(['status' => 'updated']);
            }
        }

        // Create new reaction
        PostReaction::create([
            'user_id' => Auth::id(),
            'post_id' => $post->id,
            'reaction_type' => $validated['reaction_type'],
        ]);

        // Create notification for post owner
        if ($post->user_id !== Auth::id()) {
            Notification::create([
                'user_id' => $post->user_id,
                'type' => 'post_reaction',
                'message' => Auth::user()->name . ' reacted to your post',
                'data' => [
                    'post_id' => $post->id,
                    'reactor_id' => Auth::id(),
                    'reaction_type' => $validated['reaction_type'],
                ],
            ]);
        }

        return response()->json(['status' => 'created']);
    }

    public function addComment(Request $request, Post $post)
    {
        $this->authorize('comment on posts');

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:post_comments,id',
        ]);

        $comment = PostComment::create([
            'user_id' => Auth::id(),
            'post_id' => $post->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'content' => $validated['content'],
        ]);

        // Create notification for post owner
        if ($post->user_id !== Auth::id()) {
            Notification::create([
                'user_id' => $post->user_id,
                'type' => 'post_comment',
                'message' => Auth::user()->name . ' commented on your post',
                'data' => [
                    'post_id' => $post->id,
                    'comment_id' => $comment->id,
                    'commenter_id' => Auth::id(),
                ],
            ]);
        }

        return redirect()->back()->withFragment('post-' . $post->id)->with('status', 'comment-added');
    }

    public function deleteComment(PostComment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403);
        }

        $comment->delete();

        return redirect()->back()->with('status', 'comment-deleted');
    }
}

