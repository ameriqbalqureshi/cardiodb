<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit User: {{ $user->name }}
            </h2>
            <a href="{{ route('admin.users.show', $user) }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                <i class="fas fa-arrow-left mr-1"></i> Back to Profile
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('status'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Profile Picture -->
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Profile Picture</h3>
                    
                    <div class="flex items-start space-x-6">
                        <!-- Current Profile Picture -->
                        <div class="flex-shrink-0">
                            @if($user->profile && $user->profile->profile_picture)
                                <img src="{{ Storage::url($user->profile->profile_picture) }}" 
                                     alt="{{ $user->name }}"
                                     class="w-32 h-32 rounded-full object-cover border-4 border-gray-200"
                                     id="current-profile-picture">
                            @else
                                <div class="w-32 h-32 rounded-full bg-gray-300 flex items-center justify-center border-4 border-gray-200" id="current-profile-picture">
                                    <i class="fas fa-user text-gray-500 text-4xl"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Upload New Picture -->
                        <div class="flex-1">
                            <label for="profile_picture" class="block text-sm font-medium text-gray-700 mb-2">
                                Upload New Profile Picture
                            </label>
                            <input type="file" 
                                   name="profile_picture" 
                                   id="profile_picture" 
                                   accept="image/jpeg,image/jpg,image/png,image/webp"
                                   class="block w-full text-sm text-gray-500
                                          file:mr-4 file:py-2 file:px-4
                                          file:rounded-md file:border-0
                                          file:text-sm file:font-semibold
                                          file:bg-indigo-50 file:text-indigo-700
                                          hover:file:bg-indigo-100"
                                   onchange="previewImage(event)">
                            <p class="text-xs text-gray-500 mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Accepted formats: JPEG, JPG, PNG, WebP. Max size: 5MB. Image will be resized to 800x800px.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Basic Information -->
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Basic Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email Address *</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label for="display_name" class="block text-sm font-medium text-gray-700">Display Name</label>
                            <input type="text" name="display_name" id="display_name" value="{{ old('display_name', $user->profile->display_name ?? '') }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <p class="text-xs text-gray-500 mt-1">Public name shown to other users</p>
                        </div>

                        <div>
                            <label for="designation" class="block text-sm font-medium text-gray-700">Designation/Title</label>
                            <input type="text" name="designation" id="designation" value="{{ old('designation', $user->profile->designation ?? '') }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="e.g., Senior Cardiologist, Chief of Cardiology">
                        </div>

                        <div>
                            <label for="experience_years" class="block text-sm font-medium text-gray-700">Years of Experience</label>
                            <input type="number" name="experience_years" id="experience_years" min="0" max="70" 
                                   value="{{ old('experience_years', $user->profile->experience_years ?? '') }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="mt-6">
                        <label for="certifications" class="block text-sm font-medium text-gray-700">Certifications & Qualifications</label>
                        <textarea name="certifications" id="certifications" rows="3"
                                  class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="List certifications, degrees, memberships...">{{ old('certifications', $user->profile->certifications ?? '') }}</textarea>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="personal_phone" class="block text-sm font-medium text-gray-700">Personal Phone</label>
                            <input type="text" name="personal_phone" id="personal_phone" 
                                   value="{{ old('personal_phone', $user->profile->personal_phone ?? '') }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label for="business_phone" class="block text-sm font-medium text-gray-700">Business Phone</label>
                            <input type="text" name="business_phone" id="business_phone" 
                                   value="{{ old('business_phone', $user->profile->business_phone ?? '') }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>
                </div>

                <!-- Social Media & Online Presence -->
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Social Media & Online Presence</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="linkedin_url" class="block text-sm font-medium text-gray-700">
                                <i class="fab fa-linkedin text-blue-600 mr-2"></i>LinkedIn URL
                            </label>
                            <input type="url" name="linkedin_url" id="linkedin_url" 
                                   value="{{ old('linkedin_url', $user->profile->linkedin_url ?? '') }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="https://linkedin.com/in/yourprofile">
                        </div>

                        <div>
                            <label for="facebook_url" class="block text-sm font-medium text-gray-700">
                                <i class="fab fa-facebook text-blue-600 mr-2"></i>Facebook URL
                            </label>
                            <input type="url" name="facebook_url" id="facebook_url" 
                                   value="{{ old('facebook_url', $user->profile->facebook_url ?? '') }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="https://facebook.com/yourpage">
                        </div>

                        <div>
                            <label for="instagram_url" class="block text-sm font-medium text-gray-700">
                                <i class="fab fa-instagram text-pink-600 mr-2"></i>Instagram URL
                            </label>
                            <input type="url" name="instagram_url" id="instagram_url" 
                                   value="{{ old('instagram_url', $user->profile->instagram_url ?? '') }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="https://instagram.com/yourprofile">
                        </div>

                        <div>
                            <label for="youtube_url" class="block text-sm font-medium text-gray-700">
                                <i class="fab fa-youtube text-red-600 mr-2"></i>YouTube Channel URL
                            </label>
                            <input type="url" name="youtube_url" id="youtube_url" 
                                   value="{{ old('youtube_url', $user->profile->youtube_url ?? '') }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="https://youtube.com/c/yourchannel">
                        </div>

                        <div>
                            <label for="intro_video_url" class="block text-sm font-medium text-gray-700">
                                <i class="fas fa-video text-indigo-600 mr-2"></i>Introduction Video URL
                            </label>
                            <input type="url" name="intro_video_url" id="intro_video_url" 
                                   value="{{ old('intro_video_url', $user->profile->intro_video_url ?? '') }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="YouTube or Vimeo URL">
                            <p class="text-xs text-gray-500 mt-1">Embeddable video URL (YouTube, Vimeo)</p>
                        </div>
                    </div>
                </div>

                <!-- Clinic Affiliations -->
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Clinic Affiliations</h3>
                    
                    <div class="space-y-2 max-h-96 overflow-y-auto">
                        @foreach($allClinics as $clinic)
                            @php
                                $staffCount = $clinic->users()->count();
                                $staffLimit = $clinic->subscription?->plan->max_staff ?? 0;
                                $isFull = $staffLimit > 0 && $staffCount >= $staffLimit;
                                $isAffiliatedNow = $user->clinics->contains($clinic->id);
                            @endphp
                            <label class="flex items-center p-3 border rounded {{ $isFull && !$isAffiliatedNow ? 'bg-gray-50 border-gray-200' : 'hover:bg-gray-50 border-gray-300' }}">
                                <input type="checkbox" name="clinics[]" value="{{ $clinic->id }}" 
                                       {{ $user->clinics->contains($clinic->id) ? 'checked' : '' }}
                                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <span class="ml-3 flex-1">
                                    <span class="font-medium text-gray-900">{{ $clinic->name }}</span>
                                    <span class="text-sm text-gray-600">- {{ $clinic->city }}{{ $clinic->country ? ', ' . $clinic->country->name : '' }}</span>
                                    @if($clinic->subscription)
                                        <span class="text-xs text-gray-500 ml-2">
                                            ({{ $staffCount }}/{{ $staffLimit }} staff)
                                            @if($isFull)
                                                <span class="text-red-600 font-semibold">FULL</span>
                                            @endif
                                        </span>
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-500 mt-3">
                        <i class="fas fa-info-circle mr-1"></i>
                        Admin can assign users to full clinics (bypasses subscription limits)
                    </p>
                </div>

                <!-- Specialties -->
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Specialties</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($allSpecialties as $specialty)
                            <label class="flex items-center p-3 border rounded hover:bg-gray-50">
                                <input type="checkbox" name="specialties[]" value="{{ $specialty->id }}" 
                                       {{ $user->specialties->contains($specialty->id) ? 'checked' : '' }}
                                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <span class="ml-3 text-gray-900">{{ $specialty->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('admin.users.show', $user) }}" 
                       class="px-6 py-3 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 font-medium">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-medium">
                        <i class="fas fa-save mr-2"></i>Update User Profile
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const currentPicture = document.getElementById('current-profile-picture');
                    currentPicture.outerHTML = `<img src="${e.target.result}" 
                                                     alt="Profile Preview"
                                                     class="w-32 h-32 rounded-full object-cover border-4 border-indigo-400"
                                                     id="current-profile-picture">`;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</x-app-layout>
