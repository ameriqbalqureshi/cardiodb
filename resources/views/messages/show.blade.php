<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('messages.index') }}" class="text-gray-600 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="flex items-center space-x-3">
                    @if($user->profile && $user->profile->profile_picture_thumb)
                        <img src="{{ Storage::url($user->profile->profile_picture_thumb) }}" 
                             alt="{{ $user->name }}" 
                             class="h-10 w-10 rounded-full object-cover">
                    @else
                        <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-600 font-semibold">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div>
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                            {{ $user->name }}
                            @if($user->profile && $user->profile->is_verified)
                                <svg class="inline-block w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            @endif
                        </h2>
                        <p class="text-sm text-gray-600">{{ $user->professionalRole?->name ?? 'Healthcare Professional' }}</p>
                    </div>
                </div>
            </div>
            <a href="{{ route('surgeon.profile.show', $user) }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                View Profile
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col" style="height: calc(100vh - 200px);">
                <!-- Messages Container -->
                <div class="flex-1 overflow-y-auto p-6 space-y-4" id="messagesContainer">
                    @forelse($messages as $message)
                        <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                            <div class="flex items-start space-x-2 max-w-md {{ $message->sender_id === auth()->id() ? 'flex-row-reverse space-x-reverse' : '' }}">
                                @if($message->sender_id !== auth()->id())
                                    @if($message->sender->profile && $message->sender->profile->profile_picture_thumb)
                                        <img src="{{ Storage::url($message->sender->profile->profile_picture_thumb) }}" 
                                             alt="{{ $message->sender->name }}" 
                                             class="h-8 w-8 rounded-full object-cover flex-shrink-0">
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center flex-shrink-0">
                                            <span class="text-gray-600 text-xs font-semibold">{{ substr($message->sender->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                @endif
                                
                                <div>
                                    <div class="rounded-lg px-4 py-2 {{ $message->sender_id === auth()->id() ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-900' }}">
                                        <p class="text-sm whitespace-pre-wrap break-words">{{ $message->message }}</p>
                                    </div>
                                    <div class="mt-1 flex items-center space-x-2 {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                                        <span class="text-xs text-gray-500">
                                            {{ $message->created_at->format('M j, g:i A') }}
                                        </span>
                                        @if($message->sender_id === auth()->id() && $message->read_at)
                                            <span class="text-xs text-gray-500">• Read</span>
                                        @endif
                                    </div>
                                </div>

                                @if($message->sender_id === auth()->id())
                                    @if($message->sender->profile && $message->sender->profile->profile_picture_thumb)
                                        <img src="{{ Storage::url($message->sender->profile->profile_picture_thumb) }}" 
                                             alt="{{ $message->sender->name }}" 
                                             class="h-8 w-8 rounded-full object-cover flex-shrink-0">
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-indigo-300 flex items-center justify-center flex-shrink-0">
                                            <span class="text-white text-xs font-semibold">{{ substr($message->sender->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <p class="mt-2">No messages yet. Start the conversation!</p>
                        </div>
                    @endforelse
                </div>

                <!-- Message Input Form -->
                <div class="border-t border-gray-200 p-4 bg-gray-50">
                    @if(session('success'))
                        <div class="mb-2 bg-green-100 border border-green-400 text-green-700 px-3 py-2 rounded text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-2 bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded text-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('messages.store', $user) }}" method="POST" class="flex space-x-2">
                        @csrf
                        <textarea 
                            name="message" 
                            rows="2" 
                            placeholder="Type your message..." 
                            class="flex-1 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 resize-none"
                            required
                        ></textarea>
                        <button 
                            type="submit"
                            class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 self-end">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </button>
                    </form>
                    @error('message')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-scroll to bottom on page load
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('messagesContainer');
            container.scrollTop = container.scrollHeight;
        });

        // Auto-scroll after form submission
        window.addEventListener('load', function() {
            const container = document.getElementById('messagesContainer');
            container.scrollTop = container.scrollHeight;
        });
    </script>
</x-app-layout>
