<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $user->name }}</h2>
            <a href="{{ route('admin.users.index') }}" class="text-indigo-600 hover:text-indigo-900">Back to Users</a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8">
        <!-- User Info Card -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Profile Picture -->
                <div class="flex flex-col items-center" x-data="{ showModal: false }">
                    @if($user->profile && $user->profile->profile_picture_thumb)
                        <div class="group relative cursor-pointer" @click="showModal = true">
                            <img src="{{ Storage::url($user->profile->profile_picture_thumb) }}" 
                                 alt="{{ $user->name }}" 
                                 class="w-32 h-32 rounded-lg shadow-lg object-cover mb-4 border-2 border-indigo-100 group-hover:opacity-90 transition">
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition mb-4">
                                <span class="bg-black bg-opacity-75 text-white px-3 py-1 rounded text-sm">
                                    🔍 View full size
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
                                <img src="{{ Storage::url($user->profile->profile_picture) }}" 
                                     alt="{{ $user->name }}" 
                                     class="max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl">
                                <p class="text-white text-center mt-4 text-sm">Press ESC or click outside to close</p>
                            </div>
                        </div>
                    @else
                        <div class="w-32 h-32 rounded-lg shadow-lg bg-gray-200 flex items-center justify-center mb-4 border-2 border-indigo-100">
                            <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Basic Information -->
                <div class="md:col-span-2">
                    <div class="mb-6">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $user->name }}</h1>
                        <p class="text-gray-600">{{ $user->email }}</p>
                    </div>

                    <div class="space-y-4 mb-8">
                        <div class="flex items-center">
                            <span class="text-gray-600 font-medium w-32">Professional Role:</span>
                            <span class="inline-block px-3 py-1 rounded bg-indigo-100 text-indigo-800 text-sm font-medium">
                                {{ $user->getUserRoleName() }}
                            </span>
                        </div>

                        <div class="flex items-center">
                            <span class="text-gray-600 font-medium w-32">System Role:</span>
                            @if($user->roles->count() > 0)
                                <span class="inline-block px-3 py-1 rounded bg-blue-100 text-blue-800 text-sm font-medium">
                                    {{ ucfirst($user->roles->first()->name) }}
                                </span>
                            @else
                                <span class="text-gray-400">No role assigned</span>
                            @endif
                        </div>

                        <div class="flex items-center">
                            <span class="text-gray-600 font-medium w-32">Status:</span>
                            @if($user->is_active)
                                <span class="inline-block px-3 py-1 rounded bg-green-100 text-green-800 text-sm font-medium">Active</span>
                            @else
                                <span class="inline-block px-3 py-1 rounded bg-red-100 text-red-800 text-sm font-medium">Disabled</span>
                            @endif
                        </div>

                        <div class="flex items-center">
                            <span class="text-gray-600 font-medium w-32">Verification:</span>
                            @if($user->profile && $user->profile->is_verified)
                                <span class="inline-block px-3 py-1 rounded bg-green-100 text-green-800 text-sm font-medium">✓ Verified</span>
                            @elseif($user->profile && $user->profile->verification_status === 'pending')
                                <span class="inline-block px-3 py-1 rounded bg-yellow-100 text-yellow-800 text-sm font-medium">⏳ Pending Review</span>
                            @else
                                <span class="text-gray-400 text-sm">Not verified</span>
                            @endif
                        </div>

                        <div class="flex items-center">
                            <span class="text-gray-600 font-medium w-32">Joined:</span>
                            <span class="text-gray-800">{{ $user->created_at->format('M d, Y \a\t H:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Information -->
        @if($user->profile)
            <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Profile Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <span class="text-gray-600 font-medium">Display Name:</span>
                        <p class="text-gray-800">{{ $user->profile->display_name ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-gray-600 font-medium">Designation:</span>
                        <p class="text-gray-800">{{ $user->profile->designation ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-gray-600 font-medium">Experience:</span>
                        <p class="text-gray-800">{{ $user->profile->experience_years ?? '-' }} years</p>
                    </div>
                    <div>
                        <span class="text-gray-600 font-medium">Package:</span>
                        <p class="text-gray-800">{{ ucfirst($user->profile->package_type ?? 'free') }}</p>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            @if($user->profile->personal_phone || $user->profile->business_phone)
                <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Contact Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($user->profile->personal_phone)
                            <div>
                                <span class="text-gray-600 font-medium">Personal Phone:</span>
                                <p class="text-gray-800">
                                    <a href="tel:{{ $user->profile->personal_phone }}" class="text-indigo-600 hover:text-indigo-800">
                                        {{ $user->profile->personal_phone }}
                                    </a>
                                </p>
                            </div>
                        @endif
                        @if($user->profile->business_phone)
                            <div>
                                <span class="text-gray-600 font-medium">Business Phone:</span>
                                <p class="text-gray-800">
                                    <a href="tel:{{ $user->profile->business_phone }}" class="text-indigo-600 hover:text-indigo-800">
                                        {{ $user->profile->business_phone }}
                                    </a>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Social Media Links -->
            @if($user->profile->linkedin_url || $user->profile->facebook_url || $user->profile->instagram_url || $user->profile->youtube_channel)
                <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Social Media</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if($user->profile->linkedin_url)
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                                <a href="{{ $user->profile->linkedin_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-sm">
                                    LinkedIn Profile
                                </a>
                            </div>
                        @endif
                        @if($user->profile->facebook_url)
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                                <a href="{{ $user->profile->facebook_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-sm">
                                    Facebook Page
                                </a>
                            </div>
                        @endif
                        @if($user->profile->instagram_url)
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-pink-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                                <a href="{{ $user->profile->instagram_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-sm">
                                    Instagram Profile
                                </a>
                            </div>
                        @endif
                        @if($user->profile->youtube_channel)
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>
                                <a href="{{ $user->profile->youtube_channel }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-sm">
                                    YouTube Channel
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Intro Video -->
            @if($user->profile->intro_video_url)
                <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Introduction Video</h3>
                    <div class="aspect-video bg-gray-100 rounded-lg overflow-hidden">
                        @php
                            $videoUrl = $user->profile->intro_video_url;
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

            <!-- About Section -->
            @if($user->profile->about)
                <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">About</h3>
                    <div class="text-gray-700 prose prose-sm max-w-none">{!! $user->profile->about !!}</div>
                </div>
            @endif

            <!-- Certifications -->
            @if($user->profile->certifications_text)
                <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Certifications</h3>
                    <div class="text-gray-700 whitespace-pre-wrap">{!! nl2br(e($user->profile->certifications_text)) !!}</div>
                </div>
            @endif

            <!-- Affiliated Healthcare Services -->
            @if($user->clinics->count() > 0 || true)
                <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-2xl font-bold text-gray-900">Affiliated Healthcare Services</h3>
                        <button type="button" onclick="document.getElementById('addClinicModal').classList.remove('hidden')" 
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <i class="fas fa-plus mr-2"></i>Add Healthcare Service
                        </button>
                    </div>
                    
                    @if($user->clinics->count() > 0)
                        <div class="space-y-2">
                            @foreach($user->clinics as $clinic)
                                <div class="flex items-center justify-between px-4 py-2 bg-gray-50 rounded border-l-4 border-indigo-600">
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-900">{{ $clinic->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $clinic->city }}{{ $clinic->country ? ', ' . $clinic->country->name : '' }}</p>
                                        @php
                                            $activeSubscription = $clinic->subscription ?? $clinic->activeSubscription;
                                            $staffCount = $clinic->users_count ?? $clinic->users->count();
                                        @endphp
                                        @if($activeSubscription && $activeSubscription->plan)
                                            @php
                                                $staffLimit = $activeSubscription->plan->max_staff ?? 0;
                                                $percentage = $staffLimit > 0 ? ($staffCount / $staffLimit) * 100 : 0;
                                            @endphp
                                            <p class="text-xs text-gray-500 mt-1">
                                                Staff: {{ $staffCount }}/{{ $staffLimit }}
                                                @if($percentage >= 100)
                                                    <span class="text-red-600 font-semibold">FULL</span>
                                                @elseif($percentage >= 80)
                                                    <span class="text-yellow-600">({{ $staffLimit - $staffCount }} slots left)</span>
                                                @endif
                                            </p>
                                        @else
                                            <p class="text-xs text-gray-500 mt-1">Staff: {{ $staffCount }} (No active subscription)</p>
                                        @endif
                                    </div>
                                    <form action="{{ route('admin.users.detachClinic', [$user, $clinic]) }}" method="POST" class="ml-4"
                                          onsubmit="return confirm('Remove {{ $user->name }} from {{ $clinic->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                                            <i class="fas fa-times mr-1"></i>Remove
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No affiliated healthcare services yet.</p>
                    @endif
                </div>
            @endif

            <!-- Specialties -->
            @if($user->specialties->count() > 0 || true)
                <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-2xl font-bold text-gray-900">Specialties</h3>
                        <button type="button" onclick="document.getElementById('addSpecialtyModal').classList.remove('hidden')" 
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <i class="fas fa-plus mr-2"></i>Add Specialty
                        </button>
                    </div>
                    
                    @if($user->specialties->count() > 0)
                        <div class="flex flex-wrap gap-2">
                            @foreach($user->specialties as $specialty)
                                <div class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-100 text-indigo-800 text-sm font-medium">
                                    {{ $specialty->name }}
                                    <form action="{{ route('admin.users.detachSpecialty', [$user, $specialty]) }}" method="POST" class="ml-2 inline"
                                          onsubmit="return confirm('Remove {{ $specialty->name }} specialty?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-indigo-600 hover:text-indigo-900 focus:outline-none">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No specialties assigned yet.</p>
                    @endif
                </div>
            @endif
        @endif

        <!-- Admin Actions -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Admin Actions</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Edit Full Profile -->
                <div class="border rounded-lg p-6">
                    <h4 class="font-semibold text-gray-900 mb-4">Edit User Profile</h4>
                    <a href="{{ route('admin.users.edit', $user) }}" 
                       class="w-full inline-block text-center px-4 py-2 rounded font-medium transition bg-blue-100 text-blue-800 hover:bg-blue-200">
                        <i class="fas fa-edit mr-2"></i>Edit Full Profile
                    </a>
                </div>
                
                <!-- Toggle Verification -->
                <div class="border rounded-lg p-6">
                    <h4 class="font-semibold text-gray-900 mb-4">Verification Status</h4>
                    @if($user->profile)
                        <form method="POST" action="{{ route('admin.users.updateVerification', $user) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="is_verified" value="{{ $user->profile->is_verified ? 0 : 1 }}">
                            <button type="submit" class="w-full px-4 py-2 rounded font-medium transition
                                @if($user->profile->is_verified)
                                    bg-red-100 text-red-800 hover:bg-red-200
                                @else
                                    bg-green-100 text-green-800 hover:bg-green-200
                                @endif">
                                @if($user->profile->is_verified)
                                    Remove Verification
                                @else
                                    Mark as Verified
                                @endif
                            </button>
                        </form>
                    @else
                        <p class="text-gray-500 text-sm">No profile to verify</p>
                    @endif
                </div>

                <!-- Toggle Account Status -->
                <div class="border rounded-lg p-6">
                    <h4 class="font-semibold text-gray-900 mb-4">Account Status</h4>
                    <form method="POST" action="{{ route('admin.users.updateStatus', $user) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">
                        <button type="submit" class="w-full px-4 py-2 rounded font-medium transition
                            @if($user->is_active)
                                bg-red-100 text-red-800 hover:bg-red-200
                            @else
                                bg-green-100 text-green-800 hover:bg-green-200
                            @endif">
                            @if($user->is_active)
                                Disable Account
                            @else
                                Enable Account
                            @endif
                        </button>
                    </form>
                </div>

                <!-- Change Role -->
                <div class="border rounded-lg p-6">
                    <h4 class="font-semibold text-gray-900 mb-4">Change System Role</h4>
                    <form method="POST" action="{{ route('admin.users.assignRole', $user) }}">
                        @csrf
                        @method('PATCH')
                        <select name="role" class="w-full border rounded p-2 mb-3">
                            <option value="">Select a role</option>
                            @foreach(\Spatie\Permission\Models\Role::all() as $role)
                                <option value="{{ $role->name }}" @if($user->roles->contains($role)) selected @endif>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full px-4 py-2 rounded bg-indigo-100 text-indigo-800 hover:bg-indigo-200 font-medium">
                            Assign System Role
                        </button>
                    </form>
                </div>

                <!-- Change Professional Role -->
                <div class="border rounded-lg p-6">
                    <h4 class="font-semibold text-gray-900 mb-4">Change Professional Role</h4>
                    <form method="POST" action="{{ route('admin.users.updateProfessionalRole', $user) }}">
                        @csrf
                        @method('PATCH')
                        <select name="professional_role_id" class="w-full border rounded p-2 mb-3">
                            @foreach(\App\Models\ProfessionalRole::active()->ordered()->get() as $role)
                                <option value="{{ $role->id }}" {{ $user->professional_role_id == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full px-4 py-2 rounded bg-purple-100 text-purple-800 hover:bg-purple-200 font-medium">
                            Update Professional Role
                        </button>
                    </form>
                </div>

                <!-- Delete User -->
                <div class="border rounded-lg p-6 border-red-200">
                    <h4 class="font-semibold text-red-900 mb-4">Delete User</h4>
                    <p class="text-sm text-gray-600 mb-4">
                        This action cannot be undone. All associated data will be permanently deleted.
                    </p>
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                          onsubmit="return confirm('Are you sure you want to delete {{ $user->name }}? This action cannot be undone and will delete all associated data including profile, verification records, and uploaded files.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700 font-medium">
                            Delete User Permanently
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Healthcare Service Modal -->
    <div id="addClinicModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium">Add Healthcare Service Affiliation</h3>
                <button onclick="document.getElementById('addClinicModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.users.attachClinic', $user) }}">
                @csrf
                <div class="mb-4">
                    <label for="clinic_id" class="block text-sm font-medium text-gray-700 mb-2">Select Healthcare Service</label>
                    <select name="clinic_id" id="clinic_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Choose a service...</option>
                        @php
                            $allClinics = \App\Models\Clinic::with('subscription.plan')->orderBy('name')->get();
                            $userClinicIds = $user->clinics->pluck('id')->toArray();
                        @endphp
                        @foreach($allClinics as $clinic)
                            @if(!in_array($clinic->id, $userClinicIds))
                                @php
                                    $staffCount = $clinic->users()->count();
                                    $staffLimit = $clinic->subscription?->plan->max_staff ?? 0;
                                    $isFull = $staffLimit > 0 && $staffCount >= $staffLimit;
                                @endphp
                                <option value="{{ $clinic->id }}">
                                    {{ $clinic->name }} - {{ $clinic->city }}
                                    @if($clinic->subscription)
                                        ({{ $staffCount }}/{{ $staffLimit }} staff{{ $isFull ? ' - FULL' : '' }})
                                    @endif
                                </option>
                            @endif
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Admin can add users to full services (override)</p>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="document.getElementById('addClinicModal').classList.add('hidden')"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Add Clinic
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Specialty Modal -->
    <div id="addSpecialtyModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium">Add Specialty</h3>
                <button onclick="document.getElementById('addSpecialtyModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.users.attachSpecialty', $user) }}">
                @csrf
                <div class="mb-4">
                    <label for="specialty_id" class="block text-sm font-medium text-gray-700 mb-2">Select Specialty</label>
                    <select name="specialty_id" id="specialty_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Choose a specialty...</option>
                        @php
                            $allSpecialties = \App\Models\Specialty::orderBy('name')->get();
                            $userSpecialtyIds = $user->specialties->pluck('id')->toArray();
                        @endphp
                        @foreach($allSpecialties as $specialty)
                            @if(!in_array($specialty->id, $userSpecialtyIds))
                                <option value="{{ $specialty->id }}">{{ $specialty->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="document.getElementById('addSpecialtyModal').classList.add('hidden')"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Add Specialty
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
