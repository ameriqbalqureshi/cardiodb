<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Network') }}
            </h2>
            <a href="{{ route('network.suggestions') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Find Connections
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Pending Connection Requests -->
            @if($pendingRequests->count() > 0)
                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold mb-4">Connection Requests ({{ $pendingRequests->count() }})</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($pendingRequests as $request)
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    @if($request->requester->profile && $request->requester->profile->profile_picture_thumb)
                                        <img src="{{ Storage::url($request->requester->profile->profile_picture_thumb) }}" 
                                             alt="{{ $request->requester->name }}" 
                                             class="w-12 h-12 rounded-full object-cover mr-3">
                                    @else
                                        <div class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                            <span class="text-gray-600 font-semibold">{{ substr($request->requester->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    
                                    <div>
                                        <a href="{{ route('surgeon.profile.show', $request->requester) }}" class="font-semibold hover:text-indigo-600">
                                            {{ $request->requester->profile->display_name ?? $request->requester->name }}
                                        </a>
                                        <p class="text-sm text-gray-500">
                                            {{ $request->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex space-x-2">
                                    <form action="{{ route('network.accept', $request) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">
                                            Accept
                                        </button>
                                    </form>
                                    <form action="{{ route('network.decline', $request) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300">
                                            Decline
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Sent Requests -->
            @if($sentRequests->count() > 0)
                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold mb-4">Pending Sent Requests ({{ $sentRequests->count() }})</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($sentRequests as $request)
                            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    @if($request->recipient->profile && $request->recipient->profile->profile_picture_thumb)
                                        <img src="{{ Storage::url($request->recipient->profile->profile_picture_thumb) }}" 
                                             alt="{{ $request->recipient->name }}" 
                                             class="w-10 h-10 rounded-full object-cover mr-2">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center mr-2">
                                            <span class="text-gray-600 text-sm">{{ substr($request->recipient->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    
                                    <div>
                                        <div class="font-medium text-sm">
                                            {{ $request->recipient->profile->display_name ?? $request->recipient->name }}
                                        </div>
                                        <p class="text-xs text-gray-500">Pending</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- My Connections -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">My Connections ({{ $connections->count() }})</h3>
                
                @if($connections->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($connections as $connectedUser)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex items-center mb-3">
                                    @if($connectedUser->profile && $connectedUser->profile->profile_picture_thumb)
                                        <img src="{{ Storage::url($connectedUser->profile->profile_picture_thumb) }}" 
                                             alt="{{ $connectedUser->name }}" 
                                             class="w-12 h-12 rounded-full object-cover mr-3">
                                    @else
                                        <div class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                            <span class="text-gray-600 font-semibold">{{ substr($connectedUser->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    
                                    <div class="flex-1">
                                        <a href="{{ route('surgeon.profile.show', $connectedUser) }}" class="font-semibold hover:text-indigo-600 block">
                                            {{ $connectedUser->profile->display_name ?? $connectedUser->name }}
                                        </a>
                                        @if($connectedUser->profile && $connectedUser->profile->is_verified)
                                            <span class="text-xs text-blue-600">✓ Verified</span>
                                        @endif
                                    </div>
                                </div>

                                @if($connectedUser->profile && $connectedUser->profile->specialty)
                                    <p class="text-sm text-gray-600 mb-3">{{ Str::limit($connectedUser->profile->specialty, 50) }}</p>
                                @endif

                                <div class="flex items-center justify-between">
                                    <a href="{{ route('surgeon.profile.show', $connectedUser) }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                                        View Profile
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <p>You don't have any connections yet.</p>
                        <a href="{{ route('network.suggestions') }}" class="text-indigo-600 hover:text-indigo-800 mt-2 inline-block">
                            Find surgeons to connect with
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
