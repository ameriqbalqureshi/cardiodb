<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Posts') }}
            </h2>
            <a href="{{ route('feed.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                ← Back to Feed
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    @if(session('status') == 'post-created')
                        Post created successfully!
                    @elseif(session('status') == 'post-updated')
                        Post updated successfully!
                    @elseif(session('status') == 'post-deleted')
                        Post deleted successfully!
                    @else
                        {{ session('status') }}
                    @endif
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Manage Your Posts</h3>
                        <p class="text-sm text-gray-600 mt-1">View, edit, and delete your posts from here</p>
                    </div>
                    <div class="text-2xl font-bold text-indigo-600">
                        {{ $posts->total() }}
                    </div>
                </div>
            </div>

            <!-- My Posts List -->
            <div class="space-y-6">
                @forelse($posts as $post)
                    <div class="bg-white shadow rounded-lg overflow-hidden">
                        <!-- Post Header -->
                        <div class="p-6 border-b border-gray-200">
                            <div class="flex items-start justify-between">
                                <div class="flex items-center">
                                    @if($post->user->profile && $post->user->profile->profile_picture_thumb)
                                        <img src="{{ Storage::url($post->user->profile->profile_picture_thumb) }}" 
                                             alt="{{ $post->user->name }}" 
                                             class="w-12 h-12 rounded-full object-cover mr-3 border-2 border-gray-200">
                                    @else
                                        <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center mr-3">
                                            <span class="text-indigo-600 font-semibold text-lg">
                                                {{ substr($post->user->name, 0, 1) }}
                                            </span>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $post->user->name }}</div>
                                        <div class="text-sm text-gray-500">
                                            {{ $post->created_at->diffForHumans() }}
                                            @if($post->visibility === 'connections')
                                                · <span class="text-indigo-600">🔒 Connections only</span>
                                            @else
                                                · <span class="text-green-600">🌐 Public</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Post Type Badge -->
                                <span class="px-3 py-1 text-xs font-semibold rounded-full
                                    @if($post->post_type === 'announcement') bg-yellow-100 text-yellow-800
                                    @elseif($post->post_type === 'event') bg-purple-100 text-purple-800
                                    @elseif($post->post_type === 'article') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($post->post_type) }}
                                </span>
                            </div>
                        </div>

                        <!-- Post Content -->
                        <div class="p-6">
                            <div class="text-gray-800 whitespace-pre-line mb-4">{{ $post->content }}</div>

                            <!-- Event Details -->
                            @if($post->post_type === 'event' && $post->event_date)
                                <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 mb-4">
                                    <div class="flex items-center text-purple-800 mb-2">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="font-semibold">{{ \Carbon\Carbon::parse($post->event_date)->format('M d, Y g:i A') }}</span>
                                    </div>
                                    @if($post->event_location)
                                        <div class="flex items-center text-purple-700">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <span>{{ $post->event_location }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Attachments -->
                            @if($post->attachments && count($post->attachments) > 0)
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mb-4">
                                    @foreach($post->attachments as $attachment)
                                        @if($attachment['type'] === 'image')
                                            <img src="{{ Storage::url($attachment['path']) }}" 
                                                 alt="Post attachment" 
                                                 class="rounded-lg object-cover w-full h-48">
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            <!-- Post Statistics -->
                            <div class="flex items-center gap-6 text-sm text-gray-600 pt-4 border-t border-gray-200">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-1 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z"/>
                                    </svg>
                                    <span class="font-medium">{{ $post->reactions_count }}</span>
                                    <span class="ml-1">reactions</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-1 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    <span class="font-medium">{{ $post->comments_count }}</span>
                                    <span class="ml-1">comments</span>
                                </div>
                            </div>
                        </div>

                        <!-- Post Actions -->
                        <div class="px-6 pb-6">
                            <form method="POST" action="{{ route('posts.destroy', $post) }}" 
                                  class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this post? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition font-medium text-sm">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white shadow rounded-lg p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                        <h3 class="mt-2 text-lg font-medium text-gray-900">No posts yet</h3>
                        <p class="mt-1 text-gray-500">You haven't created any posts yet. Start sharing with your network!</p>
                        <div class="mt-6">
                            <a href="{{ route('feed.index') }}" 
                               class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Create Your First Post
                            </a>
                        </div>
                    </div>
                @endforelse

                <!-- Pagination -->
                @if($posts->hasPages())
                    <div class="mt-6">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
