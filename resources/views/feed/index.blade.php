<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Activity Feed') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-6">
                
                <!-- Left Sidebar -->
                <aside class="w-full lg:w-64 flex-shrink-0">
                    <!-- User Profile Card -->
                    <div class="bg-white shadow rounded-lg p-4 mb-4 sticky top-4">
                        <div class="text-center">
                            @if(auth()->user()->profile && auth()->user()->profile->profile_picture_thumb)
                                <img src="{{ Storage::url(auth()->user()->profile->profile_picture_thumb) }}" 
                                     alt="{{ auth()->user()->name }}" 
                                     class="h-20 w-20 rounded-full object-cover mx-auto mb-3">
                            @elseif(auth()->user()->profile && auth()->user()->profile->profile_picture)
                                <img src="{{ Storage::url(auth()->user()->profile->profile_picture) }}" 
                                     alt="{{ auth()->user()->name }}" 
                                     class="h-20 w-20 rounded-full object-cover mx-auto mb-3">
                            @else
                                <div class="h-20 w-20 rounded-full bg-indigo-600 flex items-center justify-center text-white font-semibold text-2xl mx-auto mb-3">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            @endif
                            <h3 class="font-semibold text-gray-900">{{ auth()->user()->name }}</h3>
                            @if(auth()->user()->profile && auth()->user()->profile->designation)
                                <p class="text-sm text-gray-600 mt-1">{{ auth()->user()->profile->designation }}</p>
                            @endif
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <a href="{{ route('profile.edit') }}" class="text-sm text-indigo-600 hover:text-indigo-700 block text-center">
                                View Profile
                            </a>
                        </div>
                    </div>
                    <!-- Featured Healthcare Services -->
                    <div class="bg-white shadow rounded-lg p-4 mb-4">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-gray-900">Featured Healthcare Services</h4>
                            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Sponsored</span>
                        </div>
                        <div class="space-y-3">
                            @php
                                $featuredClinics = \App\Models\Clinic::where('is_active', true)
                                    ->with('country')
                                    ->inRandomOrder()
                                    ->take(3)
                                    ->get();
                            @endphp
                            
                            @forelse($featuredClinics as $clinic)
                                <div class="border-b last:border-b-0 pb-3 last:pb-0">
                                    <a href="{{ route('clinics.show', $clinic) }}" class="block group">
                                        <div class="flex items-start space-x-2">
                                            @if($clinic->picture)
                                                <img src="{{ Storage::url($clinic->picture) }}" 
                                                     alt="{{ $clinic->name }}" 
                                                     class="h-12 w-12 rounded object-cover">
                                            @else
                                                <div class="h-12 w-12 rounded bg-blue-100 flex items-center justify-center text-blue-600 font-semibold text-sm">
                                                    {{ substr($clinic->name, 0, 2) }}
                                                </div>
                                            @endif
                                            <div class="flex-1 min-w-0">
                                                <h5 class="text-sm font-medium text-gray-900 group-hover:text-indigo-600 truncate">
                                                    {{ $clinic->name }}
                                                </h5>
                                                <p class="text-xs text-gray-500 truncate">{{ $clinic->facility_type }}</p>
                                                @if($clinic->city)
                                                    <p class="text-xs text-gray-400 truncate">{{ $clinic->city }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">No services available</p>
                            @endforelse
                        </div>
                        <div class="mt-3 pt-3 border-t">
                            <a href="{{ route('clinics.search') }}" class="text-xs text-indigo-600 hover:text-indigo-700 block text-center">
                                View All Healthcare Services
                            </a>
                        </div>
                    </div>
                    <!-- Quick Links -->
                    <div class="bg-white shadow rounded-lg p-4">
                        <h4 class="font-semibold text-gray-900 mb-3">Quick Links</h4>
                        <div class="space-y-2">
                            <a href="{{ route('network.index') }}" class="flex items-center text-sm text-gray-700 hover:text-indigo-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                My Network
                            </a>
                            <a href="{{ route('my-library.index') }}" class="flex items-center text-sm text-gray-700 hover:text-indigo-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                My Library
                            </a>
                            <a href="{{ route('messages.index') }}" class="flex items-center text-sm text-gray-700 hover:text-indigo-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                </svg>
                                Messages
                            </a>
                        </div>
                    </div>
                </aside>

                <!-- Main Feed Content -->
                <main class="flex-1 min-w-0 lg:max-w-2xl lg:mx-auto">
                    @if (session('status'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- Post Creation Form -->
            <div class="bg-white shadow rounded-lg mb-6" x-data="{ expanded: false }">
                <!-- Compact View (like Facebook/LinkedIn) -->
                <div x-show="!expanded" class="p-4">
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            @if(auth()->user()->profile && auth()->user()->profile->profile_picture_thumb)
                                <img src="{{ Storage::url(auth()->user()->profile->profile_picture_thumb) }}" 
                                     alt="{{ auth()->user()->name }}" 
                                     class="h-10 w-10 rounded-full object-cover">
                            @elseif(auth()->user()->profile && auth()->user()->profile->profile_picture)
                                <img src="{{ Storage::url(auth()->user()->profile->profile_picture) }}" 
                                     alt="{{ auth()->user()->name }}" 
                                     class="h-10 w-10 rounded-full object-cover">
                            @else
                                <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-semibold">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <button @click="expanded = true" 
                            class="flex-1 text-left px-4 py-2 border border-gray-300 rounded-full hover:bg-gray-50 text-gray-500">
                            Share your thoughts, insights, or announcements...
                        </button>
                    </div>
                </div>

                <!-- Expanded Form -->
                <form x-show="expanded" action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" 
                    x-data="{ postType: 'text', showEventFields: false }" class="p-4">
                    @csrf
                    
                    <div class="mb-3">
                        <select name="post_type" x-model="postType" @change="showEventFields = (postType === 'event')" 
                            class="w-full border-gray-300 rounded-lg text-sm">
                            <option value="text">Regular Post</option>
                            <option value="announcement">Announcement</option>
                            <option value="event">Event</option>
                            <option value="article">Article</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <textarea name="content" rows="3" 
                            class="w-full border-gray-300 rounded-lg text-sm" 
                            placeholder="Share your thoughts, insights, or announcements..."
                            required></textarea>
                        @error('content')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Event-specific fields -->
                    <div x-show="showEventFields" class="mb-3 grid grid-cols-2 gap-3">
                        <div>
                            <input type="datetime-local" name="event_date" class="w-full border-gray-300 rounded-lg text-sm" placeholder="Event Date">
                        </div>
                        <div>
                            <input type="text" name="event_location" class="w-full border-gray-300 rounded-lg text-sm" placeholder="Event Location">
                        </div>
                    </div>

                    <div class="mb-3">
                        <input type="url" name="video_url" class="w-full border-gray-300 rounded-lg text-sm" placeholder="YouTube or Vimeo video URL (optional)">
                    </div>

                    <div class="mb-3">
                        <input type="file" name="attachments[]" multiple accept="image/*" class="w-full text-sm">
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t">
                        <div class="flex items-center space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" name="visibility" value="public" checked class="mr-1 text-sm">
                                <span class="text-sm text-gray-700">Public</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="visibility" value="connections" class="mr-1 text-sm">
                                <span class="text-sm text-gray-700">Connections Only</span>
                            </label>
                        </div>

                        <div class="flex space-x-2">
                            <button type="button" @click="expanded = false" 
                                class="px-4 py-1.5 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                Cancel
                            </button>
                            <button type="submit" class="px-4 py-1.5 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Post
                            </button>
                        </div>
                    </div>
                </form>
            </div>

                    <!-- Activity Feed -->
                    <div class="space-y-6">
                        @forelse($posts as $post)
                            <x-post-card :post="$post" />
                            
                            <!-- Insert sponsored clinic ad after every 3rd post -->
                            @if($loop->iteration % 3 == 0 && !$loop->last)
                                @php
                                    $sponsoredClinic = \App\Models\Clinic::where('is_active', true)
                                        ->with('country')
                                        ->inRandomOrder()
                                        ->first();
                                @endphp
                                
                                @if($sponsoredClinic)
                                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-4 border border-blue-200">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-xs font-medium text-blue-600 bg-blue-100 px-2 py-1 rounded">Sponsored Healthcare Service</span>
                                            <a href="{{ route('clinics.search') }}" class="text-xs text-blue-600 hover:text-blue-700">Why am I seeing this?</a>
                                        </div>
                                        <a href="{{ route('clinics.show', $sponsoredClinic) }}" class="block group">
                                            <div class="flex items-start space-x-4 mt-3">
                                                @if($sponsoredClinic->picture)
                                                    <img src="{{ Storage::url($sponsoredClinic->picture) }}" 
                                                         alt="{{ $sponsoredClinic->name }}" 
                                                         class="h-20 w-20 rounded-lg object-cover flex-shrink-0">
                                                @else
                                                    <div class="h-20 w-20 rounded-lg bg-blue-200 flex items-center justify-center text-blue-700 font-bold text-xl flex-shrink-0">
                                                        {{ substr($sponsoredClinic->name, 0, 2) }}
                                                    </div>
                                                @endif
                                                <div class="flex-1 min-w-0">
                                                    <h3 class="text-lg font-semibold text-gray-900 group-hover:text-indigo-600">{{ $sponsoredClinic->name }}</h3>
                                                    <p class="text-sm text-gray-600 mt-1">{{ $sponsoredClinic->facility_type }}</p>
                                                    @if($sponsoredClinic->about)
                                                        <p class="text-sm text-gray-700 mt-2 line-clamp-2">{{ Str::limit($sponsoredClinic->about, 120) }}</p>
                                                    @endif
                                                    <div class="flex items-center mt-2 text-xs text-gray-500">
                                                        @if($sponsoredClinic->city)
                                                            <span class="flex items-center mr-3">
                                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                                                </svg>
                                                                {{ $sponsoredClinic->city }}
                                                            </span>
                                                        @endif
                                                        @if($sponsoredClinic->emergency_services)
                                                            <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded mr-2">Emergency Services</span>
                                                        @endif
                                                        @if($sponsoredClinic->home_service_available)
                                                            <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded">Home Service</span>
                                                        @endif
                                                    </div>
                                                    <button class="mt-3 px-4 py-1.5 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700 transition">
                                                        Learn More
                                                    </button>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endif
                            @endif
                        @empty
                            <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
                                No posts to display. Start connecting with other surgeons or create your first post!
                            </div>
                        @endforelse

                        <div class="mt-6">
                            {{ $posts->links() }}
                        </div>
                    </div>
                </main>

                <!-- Right Sidebar -->
                <aside class="w-full lg:w-72 flex-shrink-0">
                    <!-- Suggestions Card -->
                    <div class="bg-white shadow rounded-lg p-4 mb-4 sticky top-4">
                        <h4 class="font-semibold text-gray-900 mb-3">People You May Know</h4>
                        <div class="space-y-3">
                            @php
                                $suggestions = \App\Models\User::whereHas('profile')
                                    ->where('id', '!=', auth()->id())
                                    ->whereNotIn('id', function($query) {
                                        $query->select('recipient_id')
                                            ->from('connections')
                                            ->where('requester_id', auth()->id());
                                    })
                                    ->whereNotIn('id', function($query) {
                                        $query->select('requester_id')
                                            ->from('connections')
                                            ->where('recipient_id', auth()->id());
                                    })
                                    ->with('profile')
                                    ->inRandomOrder()
                                    ->take(5)
                                    ->get();
                            @endphp
                            
                            @forelse($suggestions as $user)
                                <div class="flex items-start space-x-2">
                                    <div class="flex-shrink-0">
                                        @if($user->profile && $user->profile->profile_picture_thumb)
                                            <img src="{{ Storage::url($user->profile->profile_picture_thumb) }}" 
                                                 alt="{{ $user->name }}" 
                                                 class="h-10 w-10 rounded-full object-cover">
                                        @else
                                            <div class="h-10 w-10 rounded-full bg-gray-400 flex items-center justify-center text-white font-semibold text-sm">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <a href="{{ route('surgeon.profile.show', $user) }}" class="text-sm font-medium text-gray-900 hover:text-indigo-600 truncate block">
                                            {{ $user->name }}
                                        </a>
                                        @if($user->profile && $user->profile->designation)
                                            <p class="text-xs text-gray-500 truncate">{{ Str::limit($user->profile->designation, 30) }}</p>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">No suggestions available</p>
                            @endforelse
                        </div>
                        <div class="mt-4 pt-3 border-t">
                            <a href="{{ route('network.suggestions') }}" class="text-sm text-indigo-600 hover:text-indigo-700 block text-center">
                                View All Suggestions
                            </a>
                        </div>
                    </div>

                    <!-- Trending Topics / Stats -->
                    <div class="bg-white shadow rounded-lg p-4">
                        <h4 class="font-semibold text-gray-900 mb-3">Quick Stats</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-600">Your Connections</span>
                                <span class="font-semibold text-gray-900">
                                    {{ \App\Models\Connection::where(function($q) {
                                        $q->where('requester_id', auth()->id())
                                          ->orWhere('recipient_id', auth()->id());
                                    })->where('status', 'accepted')->count() }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-600">Your Posts</span>
                                <span class="font-semibold text-gray-900">
                                    {{ \App\Models\Post::where('user_id', auth()->id())->count() }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-600">Profile Views</span>
                                <span class="font-semibold text-gray-900">
                                    {{ auth()->user()->profile->view_count ?? 0 }}
                                </span>
                            </div>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </div>
</x-app-layout>
