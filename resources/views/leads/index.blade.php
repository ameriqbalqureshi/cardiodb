<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Leads') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                @if($leads->count() > 0)
                    <div class="divide-y divide-gray-200">
                        @foreach($leads as $lead)
                            <div class="p-6 hover:bg-gray-50 transition {{ $lead->read_at ? '' : 'bg-blue-50' }}">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <h3 class="text-lg font-semibold text-gray-900">
                                                {{ $lead->visitor_name }}
                                            </h3>
                                            @if(!$lead->read_at)
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                                    New
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <div class="flex flex-wrap gap-4 text-sm text-gray-600 mb-3">
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                                </svg>
                                                <a href="mailto:{{ $lead->visitor_email }}" class="text-indigo-600 hover:underline">
                                                    {{ $lead->visitor_email }}
                                                </a>
                                            </div>
                                            
                                            @if($lead->visitor_phone)
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                                    </svg>
                                                    <a href="tel:{{ $lead->visitor_phone }}" class="text-indigo-600 hover:underline">
                                                        {{ $lead->visitor_phone }}
                                                    </a>
                                                </div>
                                            @endif

                                            <div class="flex items-center text-gray-500">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                {{ $lead->created_at->diffForHumans() }}
                                            </div>
                                        </div>

                                        <p class="text-gray-700 mb-3">
                                            {{ Str::limit($lead->message, 150) }}
                                        </p>

                                        <div class="flex gap-3">
                                            <a href="{{ route('leads.show', $lead) }}" 
                                               class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                                                View Full Message →
                                            </a>
                                            
                                            @if(!$lead->read_at)
                                                <form method="POST" action="{{ route('leads.mark-read', $lead) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-green-600 hover:text-green-800 font-medium text-sm">
                                                        Mark as Read
                                                    </button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('leads.destroy', $lead) }}" 
                                                  class="inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this lead?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 bg-gray-50">
                        {{ $leads->links() }}
                    </div>
                @else
                    <div class="p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <h3 class="mt-2 text-lg font-medium text-gray-900">No leads yet</h3>
                        <p class="mt-1 text-gray-500">When visitors send inquiries through your profile, they will appear here.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
