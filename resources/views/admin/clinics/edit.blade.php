<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Healthcare Service</h2>
            <div class="flex space-x-4">
                <a href="{{ route('admin.clinics.gallery', $clinic) }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                    <i class="fas fa-images mr-1"></i> Manage Gallery
                </a>
                <a href="{{ route('admin.clinics.index') }}" class="text-sm text-gray-600">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto py-8">
        @role('admin')
            <h1 class="text-xl font-semibold mb-4">Edit Healthcare Service</h1>
            <form action="{{ route('admin.clinics.update', $clinic) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium">Name</label>
                    <input name="name" value="{{ old('name', $clinic->name) }}" class="mt-1 block w-full border rounded p-2" required />
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium">Facility Type</label>
                    <select name="facility_type" class="mt-1 block w-full border rounded p-2" required>
                        <option value="clinic" {{ old('facility_type', $clinic->facility_type) == 'clinic' ? 'selected' : '' }}>Clinic</option>
                        <option value="hospital" {{ old('facility_type', $clinic->facility_type) == 'hospital' ? 'selected' : '' }}>Hospital</option>
                        <option value="diagnostic_center" {{ old('facility_type', $clinic->facility_type) == 'diagnostic_center' ? 'selected' : '' }}>Diagnostic Center</option>
                        <option value="imaging_center" {{ old('facility_type', $clinic->facility_type) == 'imaging_center' ? 'selected' : '' }}>Imaging Center</option>
                        <option value="laboratory" {{ old('facility_type', $clinic->facility_type) == 'laboratory' ? 'selected' : '' }}>Medical Laboratory</option>
                        <option value="rehabilitation_center" {{ old('facility_type', $clinic->facility_type) == 'rehabilitation_center' ? 'selected' : '' }}>Rehabilitation Center</option>
                        <option value="physiotherapy_center" {{ old('facility_type', $clinic->facility_type) == 'physiotherapy_center' ? 'selected' : '' }}>Physiotherapy Center</option>
                        <option value="biomedical_engineering" {{ old('facility_type', $clinic->facility_type) == 'biomedical_engineering' ? 'selected' : '' }}>Biomedical Engineering Services</option>
                        <option value="biomedical_sales" {{ old('facility_type', $clinic->facility_type) == 'biomedical_sales' ? 'selected' : '' }}>Biomedical Sales & Distribution</option>
                        <option value="medical_supplies" {{ old('facility_type', $clinic->facility_type) == 'medical_supplies' ? 'selected' : '' }}>Medical Supplies & Disposables</option>
                        <option value="other" {{ old('facility_type', $clinic->facility_type) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('facility_type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium">Picture</label>
                    <div class="flex gap-4 mb-2">
                        @if($clinic->picture)
                            <div>
                                <img src="{{ Storage::url($clinic->picture) }}" alt="{{ $clinic->name }}" class="h-32 w-auto rounded border border-gray-300">
                                <p class="text-xs text-gray-500 mt-1">Current picture</p>
                            </div>
                        @endif
                        <div id="picture-preview-edit" class="hidden">
                            <img id="preview-image-edit" src="" alt="Preview" class="h-32 w-auto rounded border border-gray-300">
                            <p class="text-xs text-gray-500 mt-1">New preview</p>
                        </div>
                    </div>
                    <input type="file" name="picture" id="picture-input-edit" accept="image/*" class="mt-1 block w-full border rounded p-2" />
                    <p class="text-xs text-gray-500 mt-1">Max 2MB (JPEG, JPG, PNG, GIF) - Leave blank to keep current</p>
                    @error('picture')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <script>
                    document.getElementById('picture-input-edit').addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        const preview = document.getElementById('picture-preview-edit');
                        const previewImg = document.getElementById('preview-image-edit');
                        
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                previewImg.src = e.target.result;
                                preview.classList.remove('hidden');
                            }
                            reader.readAsDataURL(file);
                        }
                    });
                </script>

                <div class="mb-4">
                    <label class="block text-sm font-medium">Address</label>
                    <textarea name="address" class="mt-1 block w-full border rounded p-2">{{ old('address', $clinic->address) }}</textarea>
                    @error('address')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium">About</label>
                    <textarea name="about" rows="4" class="mt-1 block w-full border rounded p-2" placeholder="Describe the clinic, its specializations, facilities, etc.">{{ old('about', $clinic->about) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">This information will be displayed on the clinic's public page</p>
                    @error('about')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium">Specialization Focus</label>
                    <input name="specialization_focus" value="{{ old('specialization_focus', $clinic->specialization_focus) }}" class="mt-1 block w-full border rounded p-2" placeholder="e.g., Cardiology Diagnostics, Sports Rehabilitation" />
                    <p class="text-xs text-gray-500 mt-1">Primary area of expertise</p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium">Accreditation/Certification</label>
                    <input name="accreditation" value="{{ old('accreditation', $clinic->accreditation) }}" class="mt-1 block w-full border rounded p-2" placeholder="e.g., ISO 9001, NABH, JCI" />
                    <p class="text-xs text-gray-500 mt-1">Quality certifications (separate multiple with commas)</p>
                </div>

                <div class="grid grid-cols-3 gap-4 mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="home_service_available" value="1" {{ old('home_service_available', $clinic->home_service_available) ? 'checked' : '' }} class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <span class="ml-2 text-sm">Home Service Available</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="online_reports" value="1" {{ old('online_reports', $clinic->online_reports) ? 'checked' : '' }} class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <span class="ml-2 text-sm">Online Reports</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="emergency_services" value="1" {{ old('emergency_services', $clinic->emergency_services) ? 'checked' : '' }} class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <span class="ml-2 text-sm">Emergency Services</span>
                    </label>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium">City</label>
                        <input name="city" value="{{ old('city', $clinic->city) }}" class="mt-1 block w-full border rounded p-2" />
                        @error('city')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium">State/Province</label>
                        <input name="state" value="{{ old('state', $clinic->state) }}" class="mt-1 block w-full border rounded p-2" />
                        @error('state')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium">Country</label>
                        <select name="country_id" class="mt-1 block w-full border rounded p-2">
                            <option value="">Select Country</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ old('country_id', $clinic->country_id) == $country->id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('country_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Phone</label>
                        <input name="phone" value="{{ old('phone', $clinic->phone) }}" class="mt-1 block w-full border rounded p-2" />
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium">Latitude</label>
                        <input type="number" step="0.00000001" name="latitude" value="{{ old('latitude', $clinic->latitude) }}" class="mt-1 block w-full border rounded p-2" placeholder="e.g., 40.7128" />
                        @error('latitude')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Longitude</label>
                        <input type="number" step="0.00000001" name="longitude" value="{{ old('longitude', $clinic->longitude) }}" class="mt-1 block w-full border rounded p-2" placeholder="e.g., -74.0060" />
                        @error('longitude')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Subscription Status -->
                @php
                    $subscription = $clinic->activeSubscription;
                    $plan = $subscription ? $subscription->plan : null;
                @endphp
                
                @if($subscription)
                    <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded">
                        <h3 class="font-semibold text-blue-900 mb-2">Current Subscription: {{ $plan->name }}</h3>
                        <div class="text-sm text-blue-800 space-y-1">
                            <p>Status: <span class="font-semibold">{{ ucfirst($subscription->status) }}</span></p>
                            <p>Services Limit: <span class="font-semibold">{{ $plan->max_services ?? 'Unlimited' }}</span>
                                @if($plan->max_services)
                                    ({{ $clinic->services->count() }}/{{ $plan->max_services }} used)
                                @endif
                            </p>
                            <p>Staff Limit: <span class="font-semibold">{{ $plan->max_staff ?? 'Unlimited' }}</span>
                                @if($plan->max_staff)
                                    ({{ $clinic->users->count() }}/{{ $plan->max_staff }} used)
                                    @if($clinic->users->count() >= $plan->max_staff)
                                        <span class="text-red-600 font-semibold">- LIMIT REACHED</span>
                                    @elseif($clinic->users->count() >= $plan->max_staff * 0.8)
                                        <span class="text-yellow-600">- {{ $plan->max_staff - $clinic->users->count() }} slots remaining</span>
                                    @endif
                                @endif
                            </p>
                        </div>
                        @if($plan->max_staff && $clinic->users->count() >= $plan->max_staff)
                            <div class="mt-3 p-2 bg-red-50 border border-red-200 rounded">
                                <p class="text-sm text-red-800">
                                    ⚠️ Staff limit reached. New members cannot join this clinic until the subscription is upgraded or staff members are removed.
                                </p>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded">
                        <p class="text-yellow-800">⚠️ This clinic has no active subscription. Please subscribe to add services and staff.</p>
                    </div>
                @endif

                <!-- Services Section -->
                <div class="mb-6 border-t pt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        Services Offered
                        @if($plan && $plan->max_services)
                            <span class="text-sm font-normal text-gray-600">(Max: {{ $plan->max_services }})</span>
                        @endif
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">Select all services that this facility provides
                        @if($plan && $plan->max_services)
                            <span class="text-blue-600 font-medium">({{ $clinic->services->count() }}/{{ $plan->max_services }} selected)</span>
                        @endif
                    </p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-96 overflow-y-auto border rounded p-4 bg-gray-50">
                        @foreach($services as $service)
                            <div class="flex items-start">
                                <input type="checkbox" 
                                       name="services[]" 
                                       value="{{ $service->id }}" 
                                       id="service_{{ $service->id }}"
                                       {{ in_array($service->id, old('services', $clinic->services->pluck('id')->toArray())) ? 'checked' : '' }}
                                       class="mt-1 h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <label for="service_{{ $service->id }}" class="ms-2 text-sm text-gray-700 cursor-pointer">
                                    <span class="font-medium">{{ $service->name }}</span>
                                    @if($service->description)
                                        <span class="block text-xs text-gray-500 mt-0.5">{{ $service->description }}</span>
                                    @endif
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @if($plan && $plan->max_services)
                        <p class="text-xs text-gray-500 mt-2">You can select up to {{ $plan->max_services }} services based on your subscription plan.</p>
                    @endif
                </div>

                <div class="flex gap-3">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
                    <a href="{{ route('admin.clinics.index') }}" class="text-gray-600">Cancel</a>
                </div>
            </form>
        @else
            <div class="text-red-600">You do not have permission to edit clinics.</div>
            <a href="{{ route('dashboard') }}" class="text-gray-600">Return</a>
        @endrole
    </div>

    <script>
        document.getElementById('picture-input-edit')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-image-edit').src = e.target.result;
                    document.getElementById('picture-preview-edit').classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                document.getElementById('picture-preview-edit').classList.add('hidden');
            }
        });
    </script>
</x-app-layout>
