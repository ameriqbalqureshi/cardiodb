<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notifications') }}
            </h2>
            @if($notifications->where('read_at', null)->count() > 0)
                <button onclick="markAllAsRead()" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    Mark All as Read
                </button>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg divide-y divide-gray-200">
                @forelse($notifications as $notification)
                    <div class="p-4 hover:bg-gray-50 {{ is_null($notification->read_at) ? 'bg-blue-50' : '' }}">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start space-x-3 flex-1">
                                @if(isset($notification->relatedUser))
                                    <img src="{{ $notification->relatedUser->profile && $notification->relatedUser->profile->profile_picture_thumb 
                                        ? asset('storage/' . $notification->relatedUser->profile->profile_picture_thumb) 
                                        : 'https://ui-avatars.com/api/?name=' . urlencode($notification->relatedUser->name) . '&color=4F46E5&background=EEF2FF' }}" 
                                         alt="{{ $notification->relatedUser->name }}" 
                                         class="w-10 h-10 rounded-full object-cover ring-2 ring-gray-200">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <p class="text-sm {{ is_null($notification->read_at) ? 'font-semibold' : '' }}">
                                        {{ $notification->message }}
                                    </p>
                                
                                <!-- Display admin notes for verification notifications -->
                                @if(in_array($notification->type, ['verification_approved', 'verification_rejected']) && isset($notification->data['notes']) && $notification->data['notes'])
                                    <div class="mt-2 p-3 bg-gray-100 rounded-md border-l-4 {{ $notification->type === 'verification_approved' ? 'border-green-500' : 'border-red-500' }}">
                                        <p class="text-xs text-gray-600 font-semibold mb-1">Admin Message:</p>
                                        <p class="text-sm text-gray-800">{{ $notification->data['notes'] }}</p>
                                    </div>
                                @endif
                                
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>

                                <!-- Action Links Based on Notification Type -->
                                @if($notification->type === 'connection_request' && isset($notification->data['requester_id']))
                                    <a href="{{ route('network.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 mt-2 inline-block">
                                        View Connection Requests
                                    </a>
                                @elseif($notification->type === 'post_reaction' && isset($notification->data['post_id']))
                                    <a href="{{ route('feed.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 mt-2 inline-block">
                                        View Post
                                    </a>
                                @elseif($notification->type === 'post_comment' && isset($notification->data['post_id']))
                                    <a href="{{ route('feed.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 mt-2 inline-block">
                                        View Comment
                                    </a>
                                @elseif($notification->type === 'connection_accepted')
                                    <a href="{{ route('network.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 mt-2 inline-block">
                                        View Network
                                    </a>
                                @elseif(in_array($notification->type, ['verification_approved', 'verification_rejected']))
                                    <a href="{{ route('surgeon.profile.show') }}" class="text-sm text-indigo-600 hover:text-indigo-800 mt-2 inline-block">
                                        View Profile
                                    </a>
                                @endif
                                </div>
                            </div>

                            @if(is_null($notification->read_at))
                                <button onclick="markAsRead({{ $notification->id }})" class="ml-4 text-indigo-600 hover:text-indigo-800">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <p class="text-lg font-medium mb-2">No notifications yet</p>
                        <p class="text-sm">We'll notify you when something happens</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>

    <script>
        function markAsRead(notificationId) {
            fetch(`/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'marked-as-read') {
                    location.reload();
                }
            });
        }

        function markAllAsRead() {
            fetch('{{ route('notifications.mark-all-read') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                if (response.ok) {
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error marking all as read:', error);
            });
        }
    </script>
</x-app-layout>
