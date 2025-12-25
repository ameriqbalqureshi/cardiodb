<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Surgeon Profile</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-12">
        <!-- Header Card with Image and Basic Info -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 p-8">
                <!-- Profile Image -->
                <div class="flex flex-col items-center justify-start" x-data="{ showModal: false }">
                    @if ($profile && $profile->profile_picture_thumb)
                        <div class="group relative cursor-pointer" @click="showModal = true">
                            <img src="{{ Storage::url($profile->profile_picture_thumb) }}" 
                                 alt="Profile Picture" 
                                 class="w-48 h-48 rounded-lg shadow-lg object-cover mb-4 border-4 border-indigo-100 group-hover:opacity-90 transition">
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition mb-4">
                                <span class="bg-black bg-opacity-75 text-white px-3 py-1 rounded text-sm">
                                    🔍 Click to view full size
                                </span>
                            </div>
                        </div>

                        <!-- Modal -->
                        <div x-show="showModal" 
                             x-cloak
                             @click.self="showModal = false"
                             @keydown.escape.window="showModal = false"
                             class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-90 p-4"
                             style="display: none;">
                            <div class="relative max-w-7xl max-h-screen">
                                <button @click="showModal = false" 
                                        class="absolute -top-10 right-0 text-white hover:text-gray-300 text-2xl font-bold">
                                    ✕ Close
                                </button>
                                <img src="{{ Storage::url($profile->profile_picture) }}" 
                                     alt="Profile Picture" 
                                     class="max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl">
                                <p class="text-white text-center mt-4 text-sm">Press ESC or click outside to close</p>
                            </div>
                        </div>
                    @else
                        <div class="w-48 h-48 rounded-lg shadow-lg bg-gray-200 flex items-center justify-center mb-4 border-4 border-indigo-100">
                            <svg class="w-20 h-20 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    @endif
                    @auth
                        @if (Auth::id() === $user->id)
                            <a href="{{ route('surgeon.profile.edit') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium mt-2">Edit Profile</a>
                        @else
                            <!-- Connection Actions for Other Users -->
                            <div class="mt-4 w-full">
                                @php
                                    $isConnected = Auth::user()->isConnectedWith($user);
                                    $hasPending = Auth::user()->hasPendingConnectionWith($user);
                                @endphp

                                @if ($isConnected)
                                    <div class="text-center">
                                        <span class="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 rounded-lg text-sm font-semibold">
                                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Connected
                                        </span>
                                    </div>
                                @elseif ($hasPending)
                                    <div class="text-center">
                                        <span class="inline-flex items-center px-4 py-2 bg-yellow-100 text-yellow-800 rounded-lg text-sm font-semibold">
                                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                            </svg>
                                            Request Pending
                                        </span>
                                    </div>
                                @else
                                    <form action="{{ route('network.send', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                            </svg>
                                            Connect
                                        </button>
                                    </form>
                                @endif
                                
                                <!-- Send Message Button -->
                                <a href="{{ route('messages.show', $user) }}" class="mt-2 w-full inline-flex items-center justify-center px-4 py-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg text-sm font-semibold transition">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    Send Message
                                </a>
                            </div>
                        @endif
                    @endauth
                </div>

                <!-- Professional Info -->
                <div class="md:col-span-2">
                    <div class="mb-6">
                        <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $profile->display_name ?? $user->name }}</h1>
                        <p class="text-xl text-indigo-600 font-semibold mb-2">{{ $profile->designation ?? 'Cardiac Surgeon' }}</p>
                        <a href="{{ route('network.by-role', $user->professionalRole?->slug ?? 'surgeon') }}" 
                           class="inline-block px-3 py-1 text-sm rounded-full bg-indigo-100 text-indigo-700 hover:bg-indigo-200 transition">
                            {{ $user->getUserRoleName() }}
                        </a>
                    </div>

                    <div class="space-y-4">
                        <!-- Experience and Verification - always visible -->
                        <div class="flex items-center">
                            <span class="text-gray-600 font-medium w-32">Experience:</span>
                            <span class="text-gray-800">{{ $profile->experience_years ?? '-' }} years</span>
                        </div>

                        <div class="flex items-start">
                            <span class="text-gray-600 font-medium w-32">Verification:</span>
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                                @if ($profile && $profile->is_verified)
                                    bg-green-100 text-green-800
                                @elseif ($profile && $profile->verification_status === 'pending')
                                    bg-yellow-100 text-yellow-800
                                @else
                                    bg-gray-100 text-gray-800
                                @endif">
                                @if ($profile && $profile->is_verified)
                                    ✓ Verified
                                @elseif ($profile && $profile->verification_status === 'pending')
                                    ⏳ Pending Review
                                @else
                                    Unverified
                                @endif
                            </span>
                        </div>

                        @auth
                            @if(auth()->id() === $user->id || auth()->user()->isConnectedWith($user))
                                <!-- Show contact information for connections only -->
                                <div class="flex items-center">
                                    <span class="text-gray-600 font-medium w-32">Email:</span>
                                    <a href="mailto:{{ $user->email }}" class="text-indigo-600 hover:text-indigo-800 hover:underline">
                                        {{ $user->email }}
                                    </a>
                                </div>

                                @if ($profile && ($profile->personal_phone || $profile->business_phone))
                                    <div class="flex items-start">
                                        <span class="text-gray-600 font-medium w-32">Contact:</span>
                                        <div class="flex flex-col space-y-1">
                                            @if ($profile->personal_phone)
                                                <a href="tel:{{ $profile->personal_phone }}" class="text-indigo-600 hover:text-indigo-800">
                                                    📱 {{ $profile->personal_phone }} (Personal)
                                                </a>
                                            @endif
                                            @if ($profile->business_phone)
                                                <a href="tel:{{ $profile->business_phone }}" class="text-indigo-600 hover:text-indigo-800">
                                                    ☎️ {{ $profile->business_phone }} (Business)
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @else
                                <!-- Not connected message -->
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-yellow-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                        <div>
                                            <p class="text-sm font-medium text-yellow-800">Contact Information Not Available</p>
                                            <p class="text-xs text-yellow-700 mt-1">Connect with this professional to view their contact information.</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @else
                            <!-- Show lead form for non-logged-in users -->
                            <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-lg p-6 border border-indigo-200 mt-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">📧 Get in Touch</h3>
                                <p class="text-sm text-gray-600 mb-4">Interested in contacting this professional? Please fill out the form below and they will get back to you.</p>
                                
                                @if(session('success'))
                                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('leads.store', $user) }}" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Name *</label>
                                        <input type="text" name="visitor_name" value="{{ old('visitor_name') }}" required
                                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @error('visitor_name')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Email *</label>
                                        <input type="email" name="visitor_email" value="{{ old('visitor_email') }}" required
                                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @error('visitor_email')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Phone</label>
                                        <input type="text" name="visitor_phone" value="{{ old('visitor_phone') }}"
                                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @error('visitor_phone')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Message *</label>
                                        <textarea name="message" rows="4" required
                                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                  placeholder="Please describe your inquiry...">{{ old('message') }}</textarea>
                                        @error('message')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <button type="submit" 
                                            class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition font-medium">
                                        Send Inquiry
                                    </button>
                                </form>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <!-- Introductory Video Section -->
        @if ($profile && $profile->intro_video_url)
            <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Introduction Video</h3>
                <div class="aspect-video bg-gray-100 rounded-lg overflow-hidden">
                    @php
                        $videoUrl = $profile->intro_video_url;
                        $embedUrl = null;
                        
                        // Convert YouTube URLs to embed format
                        if (str_contains($videoUrl, 'youtube.com') || str_contains($videoUrl, 'youtu.be')) {
                            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $videoUrl, $matches);
                            if (isset($matches[1])) {
                                $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                            }
                        }
                        // Convert Vimeo URLs to embed format
                        elseif (str_contains($videoUrl, 'vimeo.com')) {
                            preg_match('/vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/(?:[^\/]*)\/videos\/|album\/(?:\d+)\/video\/|)(\d+)(?:$|\/|\?)/', $videoUrl, $matches);
                            if (isset($matches[1])) {
                                $embedUrl = 'https://player.vimeo.com/video/' . $matches[1];
                            }
                        }
                    @endphp
                    
                    @if ($embedUrl)
                        <iframe src="{{ $embedUrl }}" 
                                class="w-full h-full" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                        </iframe>
                    @else
                        <div class="flex items-center justify-center h-full">
                            <a href="{{ $videoUrl }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 font-medium">
                                🎥 Watch Video
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Social Media Links -->
        @if ($profile && ($profile->linkedin_url || $profile->facebook_url || $profile->instagram_url || $profile->youtube_channel))
            <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Connect with Me</h3>
                <div class="flex flex-wrap gap-4">
                    @if ($profile->linkedin_url)
                        <a href="{{ $profile->linkedin_url }}" target="_blank" 
                           class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                            LinkedIn
                        </a>
                    @endif

                    @if ($profile->facebook_url)
                        <a href="{{ $profile->facebook_url }}" target="_blank" 
                           class="flex items-center gap-2 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                            Facebook
                        </a>
                    @endif

                    @if ($profile->instagram_url)
                        <a href="{{ $profile->instagram_url }}" target="_blank" 
                           class="flex items-center gap-2 px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                            Instagram
                        </a>
                    @endif

                    @if ($profile->youtube_channel)
                        <a href="{{ $profile->youtube_channel }}" target="_blank" 
                           class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                            YouTube
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <!-- Certifications Section -->
        @if ($profile && $profile->certifications_text)
            <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Certifications & Qualifications</h3>
                <div class="text-gray-700 whitespace-pre-wrap">{!! nl2br(e($profile->certifications_text)) !!}</div>
            </div>
        @endif

        <!-- About Section -->
        @if ($profile && $profile->about)
            <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">About</h3>
                <div class="text-gray-700 prose prose-sm max-w-none">{!! $profile->about !!}</div>
            </div>
        @endif

        <!-- Healthcare Services Section -->
        @if ($user->clinics->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Affiliated Healthcare Services</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($user->clinics as $clinic)
                        <a href="{{ route('clinics.show', $clinic) }}" class="border-l-4 border-indigo-600 pl-4 py-2 block hover:bg-gray-50 transition rounded">
                            <p class="text-lg font-semibold text-indigo-600 hover:text-indigo-800">{{ $clinic->name }}</p>
                            <p class="text-sm text-gray-600">{{ $clinic->city }}@if($clinic->country), {{ $clinic->country->name }}@endif</p>
                            @if ($clinic->description)
                                <p class="text-sm text-gray-700 mt-2">{{ $clinic->description }}</p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Specialties Section -->
        @if ($user->specialties->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Specialties</h3>
                <div class="flex flex-wrap gap-3">
                    @foreach($user->specialties as $specialty)
                        <span class="inline-block bg-indigo-100 text-indigo-800 px-4 py-2 rounded-full font-medium">
                            {{ $specialty->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Library Contributions Section -->
        @if ($documents->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">Library Contributions</h3>
                    <a href="{{ route('library.index', ['author' => $user->id]) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                        View All →
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($documents as $document)
                        <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition">
                            <!-- Thumbnail -->
                            <a href="{{ route('library.show', $document->slug) }}">
                                <div class="h-40 bg-gray-200 flex items-center justify-center overflow-hidden">
                                    <img src="{{ $document->getThumbnailUrl() }}" 
                                         alt="{{ $document->title }}"
                                         class="w-full h-full object-cover">
                                </div>
                            </a>

                            <!-- Content -->
                            <div class="p-4">
                                <div class="mb-2">
                                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-indigo-100 text-indigo-800">
                                        {{ ucfirst($document->file_type) }}
                                    </span>
                                </div>

                                <h4 class="font-semibold text-base mb-2">
                                    <a href="{{ route('library.show', $document->slug) }}" class="hover:text-indigo-600">
                                        {{ Str::limit($document->title, 45) }}
                                    </a>
                                </h4>

                                @if($document->categories->count() > 0)
                                    <div class="flex flex-wrap gap-1 mb-2">
                                        @foreach($document->categories->take(2) as $category)
                                            <span class="inline-block px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-600">
                                                {{ $category->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="flex items-center justify-between text-xs text-gray-500 pt-2 border-t">
                                    <span class="flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                                        </svg>
                                        {{ $document->download_count }}
                                    </span>
                                    <span>{{ $document->published_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
