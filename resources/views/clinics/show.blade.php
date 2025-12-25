<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $clinic->name }}</h2>
                @if(!$clinic->hasActiveSubscription() || $clinic->hasExpiredSubscription())
                    <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-700 font-semibold">
                        ⚠ Subscription Expired
                    </span>
                @endif
            </div>
            <a href="{{ url()->previous() }}" class="text-sm text-gray-600">Back</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Subscription Status Warnings -->
        @php
            $subscription = $clinic->activeSubscription;
        @endphp
        
        @if(!$subscription || $clinic->hasExpiredSubscription())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-red-900">Subscription Expired</h4>
                        <p class="text-sm text-red-800">This service's subscription has expired. Please renew to continue appearing in listings.</p>
                    </div>
                </div>
            </div>
        @elseif($subscription && $subscription->status === 'trial' && $subscription->trial_ends_at)
            @php
                $daysLeft = now()->diffInDays($subscription->trial_ends_at, false);
            @endphp
            @if($daysLeft <= 7 && $daysLeft >= 0)
                <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <h4 class="font-semibold text-yellow-900">Trial Ending Soon</h4>
                            <p class="text-sm text-yellow-800">
                                Your {{ $subscription->plan->name }} trial ends in {{ $daysLeft }} day{{ $daysLeft != 1 ? 's' : '' }}. 
                                Please add payment details to continue.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        @endif
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Service Provider Details -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6">
                    @php
                        // Combine main picture and gallery photos
                        $allImages = collect();
                        if($clinic->picture) {
                            $allImages->push((object)[
                                'path' => $clinic->picture,
                                'caption' => 'Main Picture',
                                'is_main' => true
                            ]);
                        }
                        foreach($clinic->photos as $photo) {
                            $allImages->push((object)[
                                'path' => $photo->photo_path,
                                'caption' => $photo->caption ?? 'Gallery Photo',
                                'is_main' => false
                            ]);
                        }
                    @endphp

                    @if($allImages->count() > 0)
                        <div class="mb-6 -mx-6 -mt-6">
                            <!-- Main Display Photo -->
                            <img src="{{ Storage::url($allImages->first()->path) }}" 
                                 alt="{{ $allImages->first()->caption }}" 
                                 class="w-full h-48 object-cover rounded-t-lg cursor-pointer hover:opacity-90 transition"
                                 id="mainPhoto"
                                 onclick="openLightbox('{{ Storage::url($allImages->first()->path) }}')">
                            
                            <!-- Gallery Thumbnails -->
                            @if($allImages->count() > 1)
                                <div class="grid grid-cols-4 gap-2 p-4">
                                    @foreach($allImages->take(8) as $index => $image)
                                        <img src="{{ Storage::url($image->path) }}" 
                                             alt="{{ $image->caption }}" 
                                             class="w-full h-16 object-cover rounded cursor-pointer hover:opacity-75 hover:ring-2 hover:ring-indigo-500 transition"
                                             onclick="changeMainPhoto('{{ Storage::url($image->path) }}', '{{ $image->caption }}')">
                                    @endforeach
                                </div>
                                @if($allImages->count() > 8)
                                    <p class="text-center text-sm text-gray-500 pb-2">+{{ $allImages->count() - 8 }} more photos</p>
                                @endif
                            @endif
                        </div>
                    @endif

                    <h3 class="text-lg font-semibold mb-4">Service Information</h3>
                    
                    <div class="mb-3">
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-700">
                            {{ $clinic->getFacilityTypeLabel() }}
                        </span>
                    </div>

                    @if($clinic->specialization_focus)
                        <div class="mb-3">
                            <p class="text-sm text-gray-500">Specialization</p>
                            <p class="text-gray-800 font-medium">{{ $clinic->specialization_focus }}</p>
                        </div>
                    @endif

                    @if($clinic->accreditation)
                        <div class="mb-3">
                            <p class="text-sm text-gray-500">Accreditation</p>
                            <p class="text-gray-800">{{ $clinic->accreditation }}</p>
                        </div>
                    @endif

                    @if($clinic->address)
                        <div class="mb-3">
                            <p class="text-sm text-gray-500">Address</p>
                            <p class="text-gray-800">{{ $clinic->address }}</p>
                        </div>
                    @endif

                    @if($clinic->city || $clinic->state)
                        <div class="mb-3">
                            <p class="text-sm text-gray-500">Location</p>
                            <p class="text-gray-800">
                                @if($clinic->city){{ $clinic->city }}@endif
                                @if($clinic->city && $clinic->state), @endif
                                @if($clinic->state){{ $clinic->state }}@endif
                            </p>
                        </div>
                    @endif

                    @if($clinic->country)
                        <div class="mb-3">
                            <p class="text-sm text-gray-500">Country</p>
                            <p class="text-gray-800">{{ $clinic->country->name }}</p>
                        </div>
                    @endif

                    @if($clinic->phone)
                        <div class="mb-3">
                            <p class="text-sm text-gray-500">Phone</p>
                            <p class="text-gray-800">{{ $clinic->phone }}</p>
                        </div>
                    @endif

                    @if($clinic->home_service_available || $clinic->online_reports || $clinic->emergency_services)
                        <div class="mb-3">
                            <p class="text-sm text-gray-500 mb-2">Features</p>
                            <div class="space-y-1">
                                @if($clinic->home_service_available)
                                    <div class="flex items-center text-sm text-green-700">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Home Service Available
                                    </div>
                                @endif
                                @if($clinic->online_reports)
                                    <div class="flex items-center text-sm text-green-700">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Online Reports
                                    </div>
                                @endif
                                @if($clinic->emergency_services)
                                    <div class="flex items-center text-sm text-green-700">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Emergency Services
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if($clinic->services && $clinic->services->count() > 0)
                        <div class="mb-3">
                            <p class="text-sm text-gray-500 mb-2">Services Offered</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach($clinic->services as $service)
                                    <a href="{{ route('clinics.search', ['service' => $service->id]) }}" class="px-2 py-1 text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 rounded-full transition">
                                        {{ $service->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($clinic->latitude && $clinic->longitude)
                        <div class="mb-3">
                            <p class="text-sm text-gray-500">Coordinates</p>
                            <p class="text-gray-800 text-xs">{{ $clinic->latitude }}, {{ $clinic->longitude }}</p>
                        </div>
                    @endif
                </div>

                <!-- Surgeon Count -->
                <div class="bg-white rounded-lg shadow p-6 mt-6">
                    <h3 class="text-lg font-semibold mb-2">Medical Staff</h3>
                    <p class="text-3xl font-bold text-indigo-600">{{ $surgeons->count() }}</p>
                    <p class="text-sm text-gray-500">Professionals</p>
                </div>
            </div>

            <!-- Map and Surgeons -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Map -->
                @if($clinic->latitude && $clinic->longitude)
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold mb-4">Location Map</h3>
                        <div id="map" style="height: 400px; border-radius: 8px;"></div>
                    </div>
                @endif

                <!-- About Section -->
                @if($clinic->about)
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold mb-4">About This Healthcare Service</h3>
                        <div class="text-gray-700 whitespace-pre-line">{!! nl2br(e($clinic->about)) !!}</div>
                    </div>
                @endif

                <!-- Surgeons List -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">Medical Staff</h3>
                    
                    @if($surgeons->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($surgeons as $surgeon)
                                <a href="{{ route('surgeon.profile.show', $surgeon) }}" class="block p-4 border rounded-lg hover:bg-gray-50 transition">
                                    <div class="flex items-start space-x-4">
                                        @if($surgeon->profile && $surgeon->profile->profile_picture)
                                            <img src="{{ Storage::url($surgeon->profile->profile_picture) }}" 
                                                 alt="{{ $surgeon->name }}"
                                                 class="w-16 h-16 rounded-full object-cover flex-shrink-0">
                                        @else
                                            <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0">
                                                <span class="text-indigo-600 font-semibold text-xl">
                                                    {{ substr($surgeon->name, 0, 1) }}
                                                </span>
                                            </div>
                                        @endif
                                        
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-start justify-between">
                                                <div class="flex-1">
                                                    <p class="font-semibold text-gray-900">{{ $surgeon->name }}</p>
                                                    @if($surgeon->profile && $surgeon->profile->designation)
                                                        <p class="text-sm text-gray-500 mt-0.5">{{ $surgeon->profile->designation }}</p>
                                                    @endif
                                                </div>
                                                @if($surgeon->profile && $surgeon->profile->is_verified)
                                                    <svg class="w-5 h-5 text-blue-500 flex-shrink-0 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                    </svg>
                                                @endif
                                            </div>
                                            
                                            <div class="mt-2">
                                                <span class="inline-block px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-600">
                                                    {{ $surgeon->getUserRoleName() }}
                                                </span>
                                            </div>
                                            
                                            @if($surgeon->specialties && $surgeon->specialties->count() > 0)
                                                <div class="flex flex-wrap gap-1 mt-2">
                                                    @foreach($surgeon->specialties->take(2) as $specialty)
                                                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">
                                                            {{ $specialty->name }}
                                                        </span>
                                                    @endforeach
                                                    @if($surgeon->specialties->count() > 2)
                                                        <span class="text-xs text-gray-500">+{{ $surgeon->specialties->count() - 2 }} more</span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No medical staff currently associated with this clinic.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="hidden fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4" onclick="closeLightbox()">
        <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white text-4xl font-bold hover:text-gray-300 transition z-10">&times;</button>
        <img id="lightbox-img" src="" alt="" class="max-w-full max-h-full object-contain" onclick="event.stopPropagation()">
    </div>

    <script>
        function changeMainPhoto(src, caption) {
            const mainPhoto = document.getElementById('mainPhoto');
            mainPhoto.src = src;
            mainPhoto.alt = caption;
        }

        function openLightbox(src) {
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            lightboxImg.src = src;
            lightbox.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            lightbox.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close lightbox with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });
    </script>

    @if($clinic->latitude && $clinic->longitude)
        <!-- Leaflet CSS -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        
        <!-- Leaflet JS -->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize map
                var map = L.map('map').setView([{{ $clinic->latitude }}, {{ $clinic->longitude }}], 13);
                
                // Add OpenStreetMap tile layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                    maxZoom: 19
                }).addTo(map);
                
                // Add marker for clinic
                var marker = L.marker([{{ $clinic->latitude }}, {{ $clinic->longitude }}]).addTo(map);
                
                // Add popup
                marker.bindPopup('<b>{{ addslashes($clinic->name) }}</b><br>{{ addslashes($clinic->address ?? '') }}').openPopup();
            });
        </script>
    @endif
</x-app-layout>
