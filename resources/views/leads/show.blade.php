<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lead from {{ $lead->visitor_name }}
            </h2>
            <a href="{{ route('leads.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Back to Leads
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-gray-200">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $lead->visitor_name }}</h3>
                            <div class="flex items-center gap-2 mt-2">
                                @if(!$lead->read_at)
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-700">
                                        New Lead
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-700">
                                        Read
                                    </span>
                                @endif
                                <span class="text-sm text-gray-600">
                                    Received {{ $lead->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <div>
                                <p class="text-xs text-gray-500">Email</p>
                                <a href="mailto:{{ $lead->visitor_email }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                                    {{ $lead->visitor_email }}
                                </a>
                            </div>
                        </div>

                        @if($lead->visitor_phone)
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <div>
                                    <p class="text-xs text-gray-500">Phone</p>
                                    <a href="tel:{{ $lead->visitor_phone }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                                        {{ $lead->visitor_phone }}
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="p-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-3">Message</h4>
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <p class="text-gray-700 whitespace-pre-line">{{ $lead->message }}</p>
                    </div>
                </div>

                <!-- Reply Section -->
                <div class="px-6 pb-6" x-data="{ replyMessage: '' }">
                    <h4 class="text-lg font-semibold text-gray-900 mb-3">Send Reply</h4>
                    <form method="POST" action="{{ route('leads.reply', $lead) }}">
                        @csrf
                        <textarea name="reply_message" 
                                  x-model="replyMessage"
                                  rows="4" 
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mb-3"
                                  placeholder="Type your reply message here..."></textarea>
                        @error('reply_message')
                            <p class="text-red-500 text-xs mb-3">{{ $message }}</p>
                        @enderror
                        
                        <div class="flex gap-3">
                            <button type="submit" 
                                    :disabled="replyMessage.trim().length === 0"
                                    :class="replyMessage.trim().length === 0 ? 'opacity-50 cursor-not-allowed' : ''"
                                    class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition font-medium">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Send Reply via Email
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Action Buttons -->
                <div class="px-6 pb-6 flex gap-3 border-t border-gray-200 pt-6">
                    @if($lead->visitor_phone)
                        <a href="tel:{{ $lead->visitor_phone }}" 
                           class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition font-medium">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            Call
                        </a>
                    @endif

                    @if(!$lead->read_at)
                        <form method="POST" action="{{ route('leads.mark-read', $lead) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition font-medium">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Mark as Read
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('leads.destroy', $lead) }}" 
                          class="inline ml-auto"
                          onsubmit="return confirm('Are you sure you want to delete this lead?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition font-medium">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Delete
                        </button>
                    </form>
                </div>

                @if($lead->read_at)
                    <div class="px-6 pb-6 text-sm text-gray-500">
                        Read on {{ $lead->read_at->format('M d, Y \a\t g:i A') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
