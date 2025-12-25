@props(['post'])

<div id="post-{{ $post->id }}" class="bg-white shadow rounded-lg p-6" x-data="{ showComments: false, expanded: false }">
    <!-- Post Header -->
    <div class="flex items-start justify-between mb-4">
        <div class="flex items-center">
            @if($post->user->profile && $post->user->profile->profile_picture_thumb)
                <img src="{{ Storage::url($post->user->profile->profile_picture_thumb) }}" 
                     alt="{{ $post->user->name }}" 
                     class="w-12 h-12 rounded-full object-cover mr-3">
            @else
                <div class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                    <span class="text-gray-600 font-semibold">{{ substr($post->user->name, 0, 1) }}</span>
                </div>
            @endif
            
            <div>
                <a href="{{ route('surgeon.profile.show', $post->user) }}" class="font-semibold text-gray-900 hover:text-indigo-600">
                    {{ $post->user->profile->display_name ?? $post->user->name }}
                </a>
                @if($post->user->profile && $post->user->profile->is_verified)
                    <svg class="inline w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                @endif
                <div class="text-sm text-gray-500">
                    {{ $post->created_at->diffForHumans() }}
                    • 
                    <span class="text-xs">
                        {{ $post->visibility === 'public' ? '🌐 Public' : '🔒 Connections' }}
                    </span>
                </div>
            </div>
        </div>

        @if($post->user_id === auth()->id())
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                    </svg>
                </button>
                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10">
                    <form action="{{ route('posts.destroy', $post) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                            Delete Post
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <!-- Post Type Badge -->
    @if($post->post_type !== 'text')
        <div class="mb-3">
            <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                @if($post->post_type === 'announcement') bg-blue-100 text-blue-800
                @elseif($post->post_type === 'event') bg-green-100 text-green-800
                @elseif($post->post_type === 'article') bg-purple-100 text-purple-800
                @endif">
                {{ ucfirst($post->post_type) }}
            </span>
        </div>
    @endif

    <!-- Event Details -->
    @if($post->post_type === 'event' && $post->event_date)
        <div class="mb-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
            <div class="flex items-center text-sm">
                <svg class="w-4 h-4 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <strong class="mr-2">Date:</strong> {{ $post->event_date->format('M d, Y g:i A') }}
            </div>
            @if($post->event_location)
                <div class="flex items-center text-sm mt-1">
                    <svg class="w-4 h-4 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <strong class="mr-2">Location:</strong> {{ $post->event_location }}
                </div>
            @endif
        </div>
    @endif

    <!-- Post Content -->
    <div class="mb-4 text-gray-800 prose max-w-none">
        @php
            $contentLength = strlen($post->content);
            $shouldTruncate = $contentLength > 300;
            $truncatedContent = $shouldTruncate ? substr($post->content, 0, 300) : $post->content;
        @endphp
        
        @if($shouldTruncate)
            <div x-show="!expanded">
                {!! nl2br(e($truncatedContent)) !!}<span class="text-gray-500">...</span>
                <button @click="expanded = true" class="text-indigo-600 hover:text-indigo-800 font-medium ml-1">
                    Read more
                </button>
            </div>
            <div x-show="expanded" x-cloak>
                {!! nl2br(e($post->content)) !!}
                <button @click="expanded = false" class="text-indigo-600 hover:text-indigo-800 font-medium ml-1 block mt-2">
                    Show less
                </button>
            </div>
        @else
            {!! nl2br(e($post->content)) !!}
        @endif
    </div>

    <!-- Post Attachments -->
    @if($post->attachments && count($post->attachments) > 0)
        <div class="mb-4 grid grid-cols-2 gap-2">
            @foreach($post->attachments as $attachment)
                @if($attachment['type'] === 'image')
                    <img src="{{ Storage::url($attachment['path']) }}" 
                         alt="Post attachment" 
                         class="rounded-lg w-full h-48 object-cover cursor-pointer hover:opacity-90"
                         onclick="window.open('{{ Storage::url($attachment['path']) }}', '_blank')">
                @endif
            @endforeach
        </div>
    @endif

    <!-- Video Embed -->
    @if($post->video_url)
        <div class="mb-4">
            @php
                $videoId = null;
                $embedUrl = null;
                
                // YouTube detection
                if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $post->video_url, $match)) {
                    $videoId = $match[1];
                    $embedUrl = "https://www.youtube.com/embed/{$videoId}";
                }
                // Vimeo detection
                elseif (preg_match('/vimeo\.com\/(?:.*\/)?(\d+)/', $post->video_url, $match)) {
                    $videoId = $match[1];
                    $embedUrl = "https://player.vimeo.com/video/{$videoId}";
                }
            @endphp
            
            @if($embedUrl)
                <div class="relative w-full" style="padding-bottom: 56.25%;">
                    <iframe 
                        src="{{ $embedUrl }}" 
                        class="absolute top-0 left-0 w-full h-full rounded-lg"
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
            @else
                <div class="p-3 bg-gray-100 rounded-lg">
                    <a href="{{ $post->video_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        {{ Str::limit($post->video_url, 50) }}
                    </a>
                </div>
            @endif
        </div>
    @endif

    <!-- Reactions & Comments Count -->
    <div class="flex items-center justify-between py-3 border-t border-b border-gray-200 text-sm text-gray-600">
        <div>
            @if($post->reactions->count() > 0)
                <span>{{ $post->reactions->count() }} {{ Str::plural('reaction', $post->reactions->count()) }}</span>
            @endif
        </div>
        <div>
            @if($post->allComments->count() > 0)
                <button @click="showComments = !showComments" class="hover:text-indigo-600">
                    {{ $post->allComments->count() }} {{ Str::plural('comment', $post->allComments->count()) }}
                </button>
            @endif
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center justify-around py-2" x-data="{ reacted: {{ $post->hasReactedBy(auth()->user()) ? 'true' : 'false' }} }">
        <!-- Reaction Button -->
        <button @click="toggleReaction({{ $post->id }}, reacted)" 
                class="flex items-center px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition"
                :class="reacted ? 'text-indigo-600 font-semibold' : ''">
            <svg class="w-5 h-5 mr-2" :fill="reacted ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
            </svg>
            Like
        </button>

        <!-- Comment Button -->
        <button @click="showComments = !showComments" class="flex items-center px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            Comment
        </button>
    </div>

    <script>
        function toggleReaction(postId, currentState) {
            fetch(`/posts/${postId}/react`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    reaction_type: 'like'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'created' || data.status === 'updated') {
                    window.location.reload();
                } else if (data.status === 'removed') {
                    window.location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    </script>

    <!-- Comments Section -->
    <div x-show="showComments" class="mt-4 border-t border-gray-200 pt-4">
        <!-- Add Comment Form -->
        <form action="{{ route('posts.comment', $post) }}" method="POST" class="mb-4">
            @csrf
            <div class="flex items-start space-x-3">
                @if(auth()->user()->profile && auth()->user()->profile->profile_picture_thumb)
                    <img src="{{ Storage::url(auth()->user()->profile->profile_picture_thumb) }}" 
                         alt="{{ auth()->user()->name }}" 
                         class="w-8 h-8 rounded-full object-cover">
                @else
                    <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                        <span class="text-gray-600 text-sm font-semibold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                @endif
                
                <div class="flex-1">
                    <textarea name="content" rows="2" 
                        class="w-full border-gray-300 rounded-lg text-sm" 
                        placeholder="Write a comment..."
                        required></textarea>
                    <button type="submit" class="mt-2 px-4 py-1 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">
                        Post Comment
                    </button>
                </div>
            </div>
        </form>

        <!-- Comments List -->
        <div class="space-y-4">
            @foreach($post->comments as $comment)
                <div class="flex items-start space-x-3">
                    @if($comment->user->profile && $comment->user->profile->profile_picture_thumb)
                        <img src="{{ Storage::url($comment->user->profile->profile_picture_thumb) }}" 
                             alt="{{ $comment->user->name }}" 
                             class="w-8 h-8 rounded-full object-cover">
                    @else
                        <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-600 text-sm font-semibold">{{ substr($comment->user->name, 0, 1) }}</span>
                        </div>
                    @endif
                    
                    <div class="flex-1">
                        <div class="bg-gray-100 rounded-lg p-3">
                            <div class="font-semibold text-sm">
                                {{ $comment->user->profile->display_name ?? $comment->user->name }}
                            </div>
                            <div class="text-sm text-gray-800 mt-1">
                                {{ $comment->content }}
                            </div>
                        </div>
                        <div class="flex items-center mt-1 text-xs text-gray-500 space-x-3">
                            <span>{{ $comment->created_at->diffForHumans() }}</span>
                            @if($comment->user_id === auth()->id())
                                <form action="{{ route('posts.comment.delete', $comment) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            @endif
                        </div>

                        <!-- Replies -->
                        @foreach($comment->replies as $reply)
                            <div class="flex items-start space-x-3 mt-3 ml-6">
                                @if($reply->user->profile && $reply->user->profile->profile_picture_thumb)
                                    <img src="{{ Storage::url($reply->user->profile->profile_picture_thumb) }}" 
                                         alt="{{ $reply->user->name }}" 
                                         class="w-6 h-6 rounded-full object-cover">
                                @else
                                    <div class="w-6 h-6 rounded-full bg-gray-300 flex items-center justify-center">
                                        <span class="text-gray-600 text-xs font-semibold">{{ substr($reply->user->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                
                                <div class="flex-1">
                                    <div class="bg-gray-50 rounded-lg p-2">
                                        <div class="font-semibold text-xs">
                                            {{ $reply->user->profile->display_name ?? $reply->user->name }}
                                        </div>
                                        <div class="text-xs text-gray-800 mt-1">
                                            {{ $reply->content }}
                                        </div>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $reply->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
