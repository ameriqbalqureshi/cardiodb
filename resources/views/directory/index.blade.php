<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Medical Professionals Directory') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search and Filters -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <form method="GET" action="{{ route('directory.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Name Search -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   value="{{ request('name') }}"
                                   placeholder="Search by name..."
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Professional Role Filter -->
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Professional Role</label>
                            <select name="role" 
                                    id="role"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Roles</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ request('role') == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Country Filter -->
                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                            <select name="country" 
                                    id="country"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Countries</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ request('country') == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- City Search -->
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                            <input type="text" 
                                   name="city" 
                                   id="city" 
                                   value="{{ request('city') }}"
                                   placeholder="Search by city..."
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Specialty Filter -->
                        <div>
                            <label for="specialty" class="block text-sm font-medium text-gray-700 mb-1">Specialty</label>
                            <select name="specialty" 
                                    id="specialty"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Specialties</option>
                                @foreach($specialties as $specialty)
                                    <option value="{{ $specialty->id }}" {{ request('specialty') == $specialty->id ? 'selected' : '' }}>
                                        {{ $specialty->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3">
                        <button type="submit" 
                                class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Search
                        </button>
                        <a href="{{ route('directory.index') }}" 
                           class="px-6 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Clear Filters
                        </a>
                    </div>
                </form>
            </div>

            <!-- Results Count -->
            <div class="mb-4">
                <p class="text-gray-600">
                    Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} professionals
                </p>
            </div>

            <!-- Results Grid -->
            @if($users->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($users as $user)
                        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6">
                            <div class="flex items-start space-x-4">
                                <!-- Avatar -->
                                @if($user->profile && $user->profile->profile_picture_thumb)
                                    <img src="{{ Storage::url($user->profile->profile_picture_thumb) }}" 
                                         alt="{{ $user->name }}"
                                         class="w-16 h-16 rounded-full object-cover flex-shrink-0">
                                @else
                                    <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-indigo-600 font-semibold text-xl">
                                            {{ substr($user->name, 0, 1) }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Info -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between mb-1">
                                        <a href="{{ route('surgeon.profile.show', $user) }}" class="font-semibold text-gray-900 hover:text-indigo-600">
                                            {{ $user->name }}
                                        </a>
                                        @if($user->profile && $user->profile->is_verified)
                                            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        @endif
                                    </div>

                                    @if($user->profile && $user->profile->designation)
                                        <p class="text-sm text-gray-600 mb-2">{{ $user->profile->designation }}</p>
                                    @endif

                                    <!-- Professional Role -->
                                    @if($user->professionalRole)
                                        <div class="mb-2">
                                            <a href="{{ route('network.by-role', $user->professionalRole->slug) }}" 
                                               class="inline-block px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-700 hover:bg-indigo-200">
                                                {{ $user->professionalRole->name }}
                                            </a>
                                        </div>
                                    @endif

                                    <!-- Profile Stats -->
                                    @if($user->profile)
                                        <div class="flex items-center gap-3 mb-2 text-xs text-gray-500">
                                            @if($user->profile->profile_score > 0)
                                                <div class="flex items-center" title="Profile Completeness">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span>{{ number_format($user->profile->profile_score, 0) }}%</span>
                                                </div>
                                            @endif
                                            @if($user->profile->view_count > 0)
                                                <div class="flex items-center" title="Profile Views">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span>{{ number_format($user->profile->view_count) }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    <!-- Location -->
                                    @if($user->profile)
                                        <div class="text-sm text-gray-600 mb-2">
                                            <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            {{ $user->profile->city ?? 'N/A' }}@if($user->profile->country), <a href="{{ route('directory.index', ['country' => $user->profile->country->id]) }}" class="text-indigo-600 hover:text-indigo-800">{{ $user->profile->country->name }}</a>@endif
                                        </div>
                                    @endif

                                    <!-- Affiliated Clinics -->
                                    @if($user->clinics && $user->clinics->count() > 0)
                                        <div class="text-xs text-gray-600 mb-2">
                                            <strong>Clinics:</strong>
                                            @foreach($user->clinics->take(2) as $clinic)
                                                <a href="{{ route('clinics.show', $clinic) }}" class="text-indigo-600 hover:text-indigo-800">
                                                    {{ $clinic->name }}
                                                </a>@if(!$loop->last), @endif
                                            @endforeach
                                            @if($user->clinics->count() > 2)
                                                <span class="text-gray-500">+{{ $user->clinics->count() - 2 }} more</span>
                                            @endif
                                        </div>
                                    @endif

                                    <!-- Specialties -->
                                    @if($user->specialties && $user->specialties->count() > 0)
                                        <div class="flex flex-wrap gap-1 mt-2">
                                            @foreach($user->specialties->take(3) as $specialty)
                                                <a href="{{ route('directory.index', ['specialty' => $specialty->id]) }}" class="text-xs bg-gray-100 text-gray-600 hover:bg-indigo-100 hover:text-indigo-700 px-2 py-0.5 rounded transition">
                                                    {{ $specialty->name }}
                                                </a>
                                            @endforeach
                                            @if($user->specialties->count() > 3)
                                                <span class="text-xs text-gray-500">+{{ $user->specialties->count() - 3 }}</span>
                                            @endif
                                        </div>
                                    @endif

                                    <!-- Action Buttons and Contact Information -->
                                    @auth
                                        @if(auth()->id() !== $user->id)
                                            @php
                                                $isConnected = auth()->user()->isConnectedWith($user);
                                                $hasPending = auth()->user()->hasPendingConnectionWith($user);
                                            @endphp
                                            
                                            <div class="mt-3 pt-3 border-t border-gray-200 space-y-2">
                                                <!-- Connection Button -->
                                                @if($isConnected)
                                                    <div class="flex items-center justify-center text-xs text-green-700 bg-green-50 rounded py-1.5">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                        </svg>
                                                        Connected
                                                    </div>
                                                @elseif($hasPending)
                                                    <div class="flex items-center justify-center text-xs text-yellow-700 bg-yellow-50 rounded py-1.5">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                        </svg>
                                                        Pending
                                                    </div>
                                                @else
                                                    <form action="{{ route('network.send', $user) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="w-full flex items-center justify-center px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded text-xs font-medium transition">
                                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                                            </svg>
                                                            Connect
                                                        </button>
                                                    </form>
                                                @endif
                                                
                                                <!-- Message Button -->
                                                <a href="{{ route('messages.show', $user) }}" class="w-full flex items-center justify-center px-3 py-1.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded text-xs font-medium transition">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                                    </svg>
                                                    Message
                                                </a>
                                                
                                                <!-- Contact Information - Only for connected users -->
                                                @if($isConnected)
                                                    <div class="pt-2 border-t border-gray-100">
                                                        <p class="text-xs font-medium text-gray-700 mb-1.5">Contact Info:</p>
                                                        
                                                        @if($user->email)
                                                            <div class="flex items-center text-xs text-gray-600 mb-1">
                                                                <svg class="w-3 h-3 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                                                </svg>
                                                                <a href="mailto:{{ $user->email }}" class="text-indigo-600 hover:text-indigo-800 truncate">
                                                                    {{ $user->email }}
                                                                </a>
                                                            </div>
                                                        @endif
                                                        
                                                        @if($user->profile && $user->profile->personal_phone)
                                                            <div class="flex items-center text-xs text-gray-600 mb-1">
                                                                <svg class="w-3 h-3 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                                                </svg>
                                                                <a href="tel:{{ $user->profile->personal_phone }}" class="text-indigo-600 hover:text-indigo-800">
                                                                    {{ $user->profile->personal_phone }}
                                                                </a>
                                                            </div>
                                                        @endif
                                                        
                                                        @if($user->profile && $user->profile->business_phone)
                                                            <div class="flex items-center text-xs text-gray-600">
                                                                <svg class="w-3 h-3 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 3l-6 6m0 0V4m0 5h5M5 3a2 2 0 00-2 2v1c0 8.284 6.716 15 15 15h1a2 2 0 002-2v-3.28a1 1 0 00-.684-.948l-4.493-1.498a1 1 0 00-1.21.502l-1.13 2.257a11.042 11.042 0 01-5.516-5.517l2.257-1.128a1 1 0 00.502-1.21L9.228 3.683A1 1 0 008.279 3H5z"/>
                                                                </svg>
                                                                <a href="tel:{{ $user->profile->business_phone }}" class="text-indigo-600 hover:text-indigo-800">
                                                                    {{ $user->profile->business_phone }} <span class="text-gray-500">(Bus)</span>
                                                                </a>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $users->links() }}
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">No professionals found</h3>
                    <p class="mt-1 text-gray-500">Try adjusting your search filters.</p>
                    <div class="mt-6">
                        <a href="{{ route('directory.index') }}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Clear All Filters
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
