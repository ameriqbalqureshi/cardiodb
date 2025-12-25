<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $professionalRole->name }}</h2>
            <a href="{{ route('network.suggestions') }}" class="text-sm text-gray-600 hover:text-gray-900">← Back to Network</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4">
        <div class="mb-6">
            <p class="text-gray-600">Showing all {{ $professionalRole->name }} professionals in the network</p>
            <p class="text-sm text-gray-500 mt-1">{{ $users->total() }} members found</p>
        </div>

        @if($users->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($users as $user)
                    <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                        <div class="flex items-start space-x-4">
                            @if($user->profile && $user->profile->profile_picture_thumb)
                                <img src="{{ Storage::url($user->profile->profile_picture_thumb) }}" 
                                     alt="{{ $user->name }}" 
                                     class="w-16 h-16 rounded-full object-cover flex-shrink-0">
                            @else
                                <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0">
                                    <span class="text-indigo-600 text-xl font-semibold">
                                        {{ substr($user->name, 0, 1) }}
                                    </span>
                                </div>
                            @endif
                            
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('surgeon.profile.show', $user) }}" 
                                   class="font-semibold text-gray-900 hover:text-indigo-600 block truncate">
                                    {{ $user->profile->display_name ?? $user->name }}
                                </a>
                                
                                @if($user->profile && $user->profile->designation)
                                    <p class="text-sm text-gray-600 truncate">{{ $user->profile->designation }}</p>
                                @endif
                                
                                @if($user->profile && $user->profile->is_verified)
                                    <span class="inline-block mt-1 text-xs text-blue-600">✓ Verified</span>
                                @endif
                            </div>
                        </div>

                        @if($user->clinics && $user->clinics->count() > 0)
                            <div class="mt-3 text-sm text-gray-500">
                                <span class="font-medium">Clinic:</span>
                                <a href="{{ route('clinics.show', $user->clinics->first()) }}" 
                                   class="text-indigo-600 hover:underline">
                                    {{ $user->clinics->first()->name }}
                                </a>
                            </div>
                        @endif

                        @if($user->specialties && $user->specialties->count() > 0)
                            <div class="mt-2 flex flex-wrap gap-1">
                                @foreach($user->specialties->take(3) as $specialty)
                                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                                        {{ $specialty->name }}
                                    </span>
                                @endforeach
                                @if($user->specialties->count() > 3)
                                    <span class="text-xs text-gray-500">+{{ $user->specialties->count() - 3 }}</span>
                                @endif
                            </div>
                        @endif

                        @if($user->profile && ($user->profile->city || $user->profile->country))
                            <div class="mt-3 text-xs text-gray-500">
                                📍 {{ $user->profile->city }}@if($user->profile->city && $user->profile->country), @endif{{ $user->profile->country?->name }}
                            </div>
                        @endif

                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('surgeon.profile.show', $user) }}" 
                               class="flex-1 text-center px-3 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700 transition">
                                View Profile
                            </a>
                            
                            @if(!Auth::user()->isConnectedWith($user) && !Auth::user()->hasPendingConnectionWith($user))
                                <form method="POST" action="{{ route('network.send', $user) }}" class="flex-1">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full px-3 py-2 border border-indigo-600 text-indigo-600 text-sm rounded hover:bg-indigo-50 transition">
                                        Connect
                                    </button>
                                </form>
                            @elseif(Auth::user()->hasPendingConnectionWith($user))
                                <div class="flex-1 text-center px-3 py-2 bg-gray-100 text-gray-600 text-sm rounded cursor-not-allowed">
                                    Pending
                                </div>
                            @else
                                <div class="flex-1 text-center px-3 py-2 bg-green-100 text-green-700 text-sm rounded cursor-not-allowed">
                                    Connected
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $users->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <p class="text-gray-500">No {{ $roleName }} professionals found in the network yet.</p>
                <a href="{{ route('network.suggestions') }}" class="mt-4 inline-block text-indigo-600 hover:text-indigo-800">
                    Browse All Professionals
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
