<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Professional Cardiology Network</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        <!-- Hero Section -->
        <div class="relative bg-slate-800 pt-32 pb-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
            <div class="absolute top-20 right-10 w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
            <div class="absolute bottom-10 left-10 w-72 h-72 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
            
            <div class="max-w-7xl mx-auto text-center relative z-10">
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-white mb-6 leading-tight">
                    Connect with
                    <span class="text-yellow-400">
                        Cardiovascular
                    </span>
                    <br>Professionals Worldwide
                </h1>
                <p class="text-xl md:text-2xl text-slate-200 mb-10 max-w-3xl mx-auto">
                    Join the leading network for cardiac surgeons, cardiologists, and healthcare professionals. Share knowledge, collaborate, and advance cardiology together.
                </p>
                <div class="flex justify-center gap-4 flex-wrap">
                    @guest
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-indigo-600 text-white text-lg font-semibold rounded-xl hover:bg-indigo-700 transform hover:scale-105 transition shadow-lg hover:shadow-xl">
                            Get Started Free
                        </a>
                        <a href="{{ route('directory.index') }}" class="px-8 py-4 bg-white text-gray-900 text-lg font-semibold rounded-xl hover:bg-gray-100 transform hover:scale-105 transition shadow-lg">
                            Explore Directory
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="px-8 py-4 bg-indigo-600 text-white text-lg font-semibold rounded-xl hover:bg-indigo-700 transform hover:scale-105 transition shadow-lg">
                            Go to Dashboard
                        </a>
                    @endguest
                </div>
            </div>
        </div>

    <!-- Stats Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition">
                <div class="text-4xl font-bold text-indigo-600 mb-2">{{ number_format($stats['users']) }}</div>
                <div class="text-gray-600 font-medium">Active Members</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition">
                <div class="text-4xl font-bold text-blue-600 mb-2">{{ number_format($stats['healthcare_services']) }}</div>
                <div class="text-gray-600 font-medium">Healthcare Services</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition">
                <div class="text-4xl font-bold text-green-600 mb-2">{{ number_format($stats['verified_professionals']) }}</div>
                <div class="text-gray-600 font-medium">Verified Professionals</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition">
                <div class="text-4xl font-bold text-purple-600 mb-2">{{ number_format($stats['documents']) }}</div>
                <div class="text-gray-600 font-medium">Research Documents</div>
            </div>
        </div>
    </div>

    <!-- Recently Joined Members -->
    @if($recentUsers->count() > 0)
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Recently Joined Professionals</h2>
            <p class="text-xl text-gray-600">Connect with the newest members of our community</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($recentUsers as $user)
                <a href="{{ route('surgeon.profile.show', $user) }}" class="block bg-white rounded-xl p-6 shadow-lg border border-gray-100 hover:shadow-xl hover:border-indigo-200 transition group">
                    <div class="flex items-start space-x-4">
                        <img src="{{ $user->profile && $user->profile->profile_picture ? asset('storage/' . $user->profile->profile_picture) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&color=4F46E5&background=EEF2FF' }}" 
                             alt="{{ $user->name }}" 
                             class="w-16 h-16 rounded-full object-cover ring-4 ring-indigo-100 group-hover:ring-indigo-200 transition">
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-900 group-hover:text-indigo-600 transition">{{ $user->name }}</h3>
                            @if($user->professionalRole)
                                <p class="text-sm text-indigo-600 font-medium">{{ $user->professionalRole->name }}</p>
                            @endif
                            @if($user->profile && $user->profile->country)
                                <p class="text-sm text-gray-600">{{ $user->profile->country->name }}</p>
                            @endif
                            @if($user->profile && $user->profile->is_verified)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-2">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Verified
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('directory.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-semibold group">
                View All Members
                <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
    @endif

    <!-- Top Ranked Members -->
    @if($topRanked->count() > 0)
    <div class="bg-gradient-to-br from-indigo-50 to-blue-50 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Top Ranked Professionals</h2>
                <p class="text-xl text-gray-600">Recognized leaders in the cardiology community</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-8">
                @foreach($topRanked as $index => $user)
                    <a href="{{ route('surgeon.profile.show', $user) }}" class="block bg-white rounded-2xl p-8 shadow-xl border-2 {{ $index === 0 ? 'border-yellow-300' : 'border-gray-100' }} hover:shadow-2xl transition relative group">
                        @if($index < 3)
                            <div class="absolute -top-4 -right-4 w-12 h-12 rounded-full flex items-center justify-center font-bold text-white shadow-lg
                                {{ $index === 0 ? 'bg-gradient-to-br from-yellow-400 to-yellow-600' : '' }}
                                {{ $index === 1 ? 'bg-gradient-to-br from-gray-300 to-gray-500' : '' }}
                                {{ $index === 2 ? 'bg-gradient-to-br from-orange-400 to-orange-600' : '' }}">
                                #{{ $index + 1 }}
                            </div>
                        @endif
                        <div class="text-center">
                            <img src="{{ $user->profile && $user->profile->profile_picture ? asset('storage/' . $user->profile->profile_picture) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&color=4F46E5&background=EEF2FF' }}" 
                                 alt="{{ $user->name }}" 
                                 class="w-24 h-24 rounded-full mx-auto object-cover ring-4 ring-indigo-100 mb-4">
                            <h3 class="font-bold text-xl text-gray-900 mb-1">{{ $user->name }}</h3>
                            @if($user->professionalRole)
                                <p class="text-indigo-600 font-medium text-sm mb-1">{{ $user->professionalRole->name }}</p>
                            @endif
                            @if($user->profile && $user->profile->country)
                                <p class="text-gray-500 text-xs mb-3">{{ $user->profile->country->name }}</p>
                            @endif
                            <div class="flex items-center justify-center space-x-2 text-indigo-600 font-semibold">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span>{{ number_format($user->ranking_score ?? 0) }} pts</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Recently Added Healthcare Services -->
    @if($recentClinics->count() > 0)
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Recently Added Healthcare Services</h2>
            <p class="text-xl text-gray-600">Discover the newest facilities in our network</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($recentClinics as $clinic)
                <a href="{{ route('clinics.show', $clinic) }}" class="block bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl hover:border-indigo-200 transition group">
                    <div class="flex items-start space-x-4">
                        @if($clinic->picture)
                            <img src="{{ asset('storage/' . $clinic->picture) }}" alt="{{ $clinic->name }}" class="w-20 h-20 rounded-lg object-cover">
                        @else
                            <div class="w-20 h-20 rounded-lg bg-gradient-to-br from-indigo-400 to-blue-500 flex items-center justify-center text-white text-2xl font-bold">
                                {{ substr($clinic->name, 0, 1) }}
                            </div>
                        @endif
                        <div class="flex-1">
                            <h3 class="font-bold text-xl text-gray-900 group-hover:text-indigo-600 transition mb-2">{{ $clinic->name }}</h3>
                            <div class="space-y-1 text-sm text-gray-600">
                                @if($clinic->city)
                                    <p class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        {{ $clinic->city }}{{ $clinic->country ? ', ' . $clinic->country->name : '' }}
                                    </p>
                                @endif
                                @if($clinic->phone)
                                    <p class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        {{ $clinic->phone }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('clinics.search') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-semibold group">
                View All Healthcare Services
                <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
    @endif

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-indigo-600 to-blue-600 py-20">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-white mb-6">Ready to Join Our Community?</h2>
            <p class="text-xl text-indigo-100 mb-8">Connect with thousands of cardiovascular professionals worldwide</p>
            @guest
                <a href="{{ route('register') }}" class="inline-block px-8 py-4 bg-white text-indigo-600 text-lg font-semibold rounded-xl hover:bg-gray-100 transform hover:scale-105 transition shadow-xl">
                    Create Your Free Account
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="inline-block px-8 py-4 bg-white text-indigo-600 text-lg font-semibold rounded-xl hover:bg-gray-100 transform hover:scale-105 transition shadow-xl">
                    Go to Your Dashboard
                </a>
            @endguest
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-sm">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            </div>
        </div>
    </footer>
    </div>
</body>
</html>
