<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Surgeon Profile</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-8">
        @if (session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        @if (session('status'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                Profile updated successfully!
            </div>
        @endif

        <form action="{{ route('surgeon.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="mb-4">
                <label class="block text-sm font-medium">Display Name</label>
                <input name="display_name" value="{{ old('display_name', $profile->display_name) }}" class="mt-1 block w-full border rounded p-2" />
            </div>

            <!-- Professional Role -->
            <div class="mb-4">
                <label class="block text-sm font-medium">Professional Role</label>
                <select name="professional_role_id" class="mt-1 block w-full border rounded p-2" required>
                    @foreach(\App\Models\ProfessionalRole::active()->ordered()->get() as $role)
                        <option value="{{ $role->id }}" {{ old('professional_role_id', Auth::user()->professional_role_id) == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Select the role that best describes your profession</p>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Designation</label>
                <input name="designation" value="{{ old('designation', $profile->designation) }}" class="mt-1 block w-full border rounded p-2" />
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Experience (years)</label>
                <input name="experience_years" type="number" min="0" value="{{ old('experience_years', $profile->experience_years) }}" class="mt-1 block w-32 border rounded p-2" />
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Certifications</label>
                <textarea name="certifications_text" class="mt-1 block w-full border rounded p-2">{{ old('certifications_text', $profile->certifications_text) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">About Me</label>
                <textarea name="about" id="about" class="mt-1 block w-full border rounded p-2">{{ old('about', $profile->about) }}</textarea>
                <script src="https://cdn.tiny.cloud/1/{{ env('TINYMCE_API_KEY') }}/tinymce/6/tinymce.min.js"></script>
                <script>
                    tinymce.init({
                        selector: '#about',
                        plugins: 'lists link image media table code fullscreen',
                        toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code',
                        height: 400,
                        branding: false,
                    });
                </script>
            </div>

            <!-- Location Section -->
            <div class="mt-8 mb-6 border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Location</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">City</label>
                        <input name="city" type="text" value="{{ old('city', $profile->city) }}" 
                               class="mt-1 block w-full border rounded p-2" placeholder="e.g. Boston" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">State/Province</label>
                        <input name="state" type="text" value="{{ old('state', $profile->state) }}" 
                               class="mt-1 block w-full border rounded p-2" placeholder="e.g. Massachusetts" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Country</label>
                        <select name="country_id" class="mt-1 block w-full border rounded p-2">
                            <option value="">Select Country</option>
                            @foreach(\App\Models\Country::active()->orderBy('name')->get() as $country)
                                <option value="{{ $country->id }}" {{ old('country_id', $profile->country_id) == $country->id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Contact Information Section -->
            <div class="mt-8 mb-6 border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Contact Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Personal Phone</label>
                        <input name="personal_phone" type="tel" value="{{ old('personal_phone', $profile->personal_phone) }}" 
                               class="mt-1 block w-full border rounded p-2" placeholder="+1 234 567 8900" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Business Phone</label>
                        <input name="business_phone" type="tel" value="{{ old('business_phone', $profile->business_phone) }}" 
                               class="mt-1 block w-full border rounded p-2" placeholder="+1 234 567 8901" />
                    </div>
                </div>
            </div>

            <!-- Social Media Section -->
            <div class="mt-8 mb-6 border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Social Media & Video</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">LinkedIn Profile</label>
                        <input name="linkedin_url" type="url" value="{{ old('linkedin_url', $profile->linkedin_url) }}" 
                               class="mt-1 block w-full border rounded p-2" placeholder="https://linkedin.com/in/yourprofile" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Facebook Page</label>
                        <input name="facebook_url" type="url" value="{{ old('facebook_url', $profile->facebook_url) }}" 
                               class="mt-1 block w-full border rounded p-2" placeholder="https://facebook.com/yourpage" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Instagram Profile</label>
                        <input name="instagram_url" type="url" value="{{ old('instagram_url', $profile->instagram_url) }}" 
                               class="mt-1 block w-full border rounded p-2" placeholder="https://instagram.com/yourprofile" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">YouTube Channel</label>
                        <input name="youtube_channel" type="url" value="{{ old('youtube_channel', $profile->youtube_channel) }}" 
                               class="mt-1 block w-full border rounded p-2" placeholder="https://youtube.com/@yourchannel" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Intro Video URL (YouTube or Vimeo)</label>
                        <input name="intro_video_url" type="url" value="{{ old('intro_video_url', $profile->intro_video_url) }}" 
                               class="mt-1 block w-full border rounded p-2" placeholder="https://youtube.com/watch?v=... or https://vimeo.com/..." />
                        <p class="text-xs text-gray-500 mt-1">Optional: Add an introductory video to showcase your expertise</p>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Profile Picture</label>
                <input type="file" name="profile_picture" id="profile_picture" accept="image/*" class="mt-1" />
                <div class="mt-2" id="profile_picture_preview_container">
                    <img id="profile_picture_preview" 
                         src="{{ $profile->profile_picture ? Storage::url($profile->profile_picture) : '' }}" 
                         alt="profile" 
                         class="w-24 h-24 object-cover rounded {{ $profile->profile_picture ? '' : 'hidden' }}" />
                </div>
            </div>

            <script>
                document.getElementById('profile_picture').addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    const preview = document.getElementById('profile_picture_preview');
                    
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                            preview.classList.remove('hidden');
                        }
                        reader.readAsDataURL(file);
                    }
                });
            </script>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Healthcare Services</label>
                <select name="clinic_ids[]" multiple size="10" class="mt-1 block w-full border rounded p-2">
                    @foreach($clinics as $clinic)
                        @php
                            $subscription = $clinic->activeSubscription;
                            $plan = $subscription ? $subscription->plan : null;
                            $currentStaff = $clinic->users()->count();
                            $maxStaff = $plan ? $plan->max_staff : 0;
                            $canAddStaff = $clinic->canAddStaff();
                            $isFull = !$canAddStaff && !in_array($clinic->id, $user->clinics->pluck('id')->toArray());
                        @endphp
                        <option value="{{ $clinic->id }}" 
                                @if(in_array($clinic->id, old('clinic_ids', $user->clinics->pluck('id')->toArray() ?? []))) selected @endif
                                @if($isFull) disabled class="text-gray-400" @endif>
                            {{ $clinic->name }} - {{ $clinic->city }}
                            @if($plan)
                                ({{ $currentStaff }}{{ $maxStaff ? '/' . $maxStaff : '' }} staff)
                            @endif
                            @if($isFull)
                                - FULL
                            @endif
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">
                    Hold Ctrl (Windows) or Cmd (Mac) to select multiple clinics.
                    Clinics marked "FULL" have reached their subscription staff limit.
                </p>
            </div>

            <!-- Specialties Section -->
            <div class="mt-8 mb-6 border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Specialties</h3>
                <p class="text-sm text-gray-600 mb-4">Select all specialties that apply to your practice</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-96 overflow-y-auto border rounded p-4 bg-gray-50">
                    @foreach($specialties as $s)
                        <div class="flex items-start">
                            <input type="checkbox" 
                                   name="specialty_ids[]" 
                                   value="{{ $s->id }}" 
                                   id="specialty_{{ $s->id }}"
                                   @if(in_array($s->id, old('specialty_ids', $user->specialties->pluck('id')->toArray() ?? []))) checked @endif
                                   class="mt-1 h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="specialty_{{ $s->id }}" class="ms-2 text-sm text-gray-700 cursor-pointer">
                                {{ $s->name }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
                <a href="{{ route('surgeon.profile.show') }}" class="text-sm text-gray-600">View public profile</a>
            </div>
        </form>

        <!-- Verification Request Section -->
        @if($profile && !$profile->is_verified)
            <div class="mt-12 border-t pt-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Request Profile Verification</h3>
                
                @if($profile->verification_status === 'pending')
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-yellow-600 me-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                            </svg>
                            <div>
                                <h4 class="font-semibold text-yellow-800">Verification Pending</h4>
                                <p class="text-sm text-yellow-700">Your verification request is being reviewed by our admin team.</p>
                                @if($profile->verification_requested_at)
                                    <p class="text-xs text-yellow-600 mt-1">Submitted on {{ $profile->verification_requested_at->format('M d, Y') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-white border rounded-lg p-6">
                        <p class="text-gray-600 mb-4">Submit verification documents to get a verified badge on your profile. This helps other surgeons trust your credentials.</p>
                        
                        <form method="POST" action="{{ route('surgeon.profile.request_verification') }}" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Verification Evidence</label>
                                <p class="text-xs text-gray-500 mb-2">Upload your medical license, certificates, or other credentials (JPG, PNG, or PDF, max 10MB)</p>
                                <input type="file" name="evidence" accept="image/jpeg,image/png,application/pdf" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Additional Notes (Optional)</label>
                                <textarea name="note" rows="3" class="mt-1 block w-full border rounded p-2" placeholder="Add any additional information about your credentials..."></textarea>
                            </div>

                            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 transition">
                                Submit Verification Request
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @elseif($profile && $profile->is_verified)
            <div class="mt-12 border-t pt-8">
                <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-green-600 me-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <div>
                            <h4 class="font-semibold text-green-800">Profile Verified ✓</h4>
                            <p class="text-sm text-green-700">Your profile has been verified by our admin team.</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Change Password Section -->
        <div class="mt-12 border-t pt-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Change Password</h3>
            
            @if (session('password-updated'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    Password updated successfully!
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="bg-gray-50 rounded-lg p-6">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password</label>
                    <input type="password" 
                           id="current_password" 
                           name="current_password" 
                           required 
                           autocomplete="current-password"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    @error('current_password', 'updatePassword')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           autocomplete="new-password"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    @error('password', 'updatePassword')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Password must be at least 8 characters</p>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           required 
                           autocomplete="new-password"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    @error('password_confirmation', 'updatePassword')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 transition">
                    Update Password
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
