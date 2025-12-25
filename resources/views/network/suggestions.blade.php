<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Suggested Connections') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">
                <!-- Search Box -->
                <div class="mb-6">
                    <form action="{{ route('network.suggestions') }}" method="GET" class="flex gap-4">
                        <div class="flex-1">
                            <input type="text" 
                                   name="search" 
                                   value="{{ $search ?? '' }}" 
                                   placeholder="Search by name, specialty, city, or keyword..." 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                            <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Search
                        </button>
                        @if($search)
                            <a href="{{ route('network.suggestions') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                                Clear
                            </a>
                        @endif
                    </form>
                    @if($search)
                        <p class="text-sm text-gray-600 mt-2">
                            Showing results for: <strong>{{ $search }}</strong>
                        </p>
                    @endif
                </div>

                <h3 class="text-lg font-semibold mb-6">
                    {{ $search ? 'Search Results' : 'Surgeons You May Know' }}
                    @if($suggestions->count() > 0)
                        <span class="text-sm font-normal text-gray-500">({{ $suggestions->count() }} found)</span>
                    @endif
                </h3>
                
                @if($suggestions->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($suggestions as $surgeon)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                <div class="text-center mb-4">
                                    @if($surgeon->profile && $surgeon->profile->profile_picture_thumb)
                                        <img src="{{ Storage::url($surgeon->profile->profile_picture_thumb) }}" 
                                             alt="{{ $surgeon->name }}" 
                                             class="w-20 h-20 rounded-full object-cover mx-auto mb-3">
                                    @else
                                        <div class="w-20 h-20 rounded-full bg-gray-300 flex items-center justify-center mx-auto mb-3">
                                            <span class="text-gray-600 text-2xl font-semibold">{{ substr($surgeon->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    
                                    <a href="{{ route('surgeon.profile.show', $surgeon) }}" class="font-semibold text-lg hover:text-indigo-600 block">
                                        {{ $surgeon->profile->display_name ?? $surgeon->name }}
                                    </a>
                                    
                                    <a href="{{ route('network.by-role', $surgeon->professionalRole?->slug ?? 'surgeon') }}" 
                                       class="inline-block mt-1 px-2 py-0.5 text-xs rounded-full bg-indigo-100 text-indigo-700 hover:bg-indigo-200 transition">
                                        {{ $surgeon->getUserRoleName() }}
                                    </a>
                                    
                                    @if($surgeon->profile && $surgeon->profile->is_verified)
                                        <span class="text-xs text-blue-600 block mt-1">✓ Verified</span>
                                    @endif
                                </div>

                                @if($surgeon->profile && $surgeon->profile->designation)
                                    <p class="text-sm text-gray-600 text-center mb-2">
                                        {{ Str::limit($surgeon->profile->designation, 60) }}
                                    </p>
                                @endif

                                @if($surgeon->clinics && $surgeon->clinics->count() > 0)
                                    <p class="text-xs text-gray-500 text-center mb-2">
                                        📍 <a href="{{ route('clinics.show', $surgeon->clinics->first()) }}" class="hover:text-indigo-600 hover:underline">{{ $surgeon->clinics->first()->name }}</a>
                                        @if(Auth::user()->clinics->first() && Auth::user()->clinics->first()->id === $surgeon->clinics->first()->id)
                                            <span class="text-indigo-600 font-semibold">• Same Clinic</span>
                                        @endif
                                    </p>
                                @endif

                                @if($surgeon->profile && ($surgeon->profile->city || $surgeon->profile->state || $surgeon->profile->country))
                                    <p class="text-xs text-gray-500 text-center mb-3">
                                        {{ $surgeon->profile->city }}@if($surgeon->profile->city && ($surgeon->profile->state || $surgeon->profile->country)), @endif
                                        {{ $surgeon->profile->state }}@if($surgeon->profile->state && $surgeon->profile->country), @endif
                                        {{ $surgeon->profile->country?->name }}
                                    </p>
                                @endif

                                @if($surgeon->profile && $surgeon->profile->specialties && $surgeon->profile->specialties->count() > 0)
                                    <div class="flex flex-wrap gap-1 justify-center mb-4">
                                        @php
                                            $userSpecialtyIds = Auth::user()->profile ? Auth::user()->profile->specialties->pluck('id')->toArray() : [];
                                        @endphp
                                        @foreach($surgeon->profile->specialties->take(3) as $specialty)
                                            <span class="px-2 py-1 text-xs rounded {{ in_array($specialty->id, $userSpecialtyIds) ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'bg-gray-100 text-gray-700' }}">
                                                {{ $specialty->name }}
                                                @if(in_array($specialty->id, $userSpecialtyIds))
                                                    ✓
                                                @endif
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="flex items-center justify-center space-x-2">
                                    <form action="{{ route('network.send', $surgeon) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">
                                            Connect
                                        </button>
                                    </form>
                                    <a href="{{ route('surgeon.profile.show', $surgeon) }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300">
                                        View Profile
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-lg font-medium mb-2">No suggestions available at the moment</p>
                        <p class="text-sm">Check back later for more connection suggestions</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
