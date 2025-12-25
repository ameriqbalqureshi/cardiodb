<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Photo Gallery: {{ $clinic->name }}
            </h2>
            <a href="{{ route('admin.clinics.edit', $clinic) }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                <i class="fas fa-arrow-left mr-1"></i> Back to Clinic
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Status Messages -->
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

            @if(session('warning'))
                <div class="mb-4 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                    {{ session('warning') }}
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

            <!-- Subscription Info -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Gallery Limit</h3>
                        @php
                            $currentCount = $clinic->photos()->count();
                            $maxPhotos = $clinic->subscription?->plan->max_photos;
                            $percentage = $maxPhotos ? ($currentCount / $maxPhotos) * 100 : 0;
                        @endphp
                        <p class="text-gray-600">
                            Current: <span class="font-bold">{{ $currentCount }}</span> 
                            / 
                            Maximum: <span class="font-bold">{{ $maxPhotos ?? 'Unlimited' }}</span>
                            @if($maxPhotos)
                                ({{ number_format($percentage, 1) }}% used)
                            @endif
                        </p>
                    </div>
                    
                    @if($clinic->subscription)
                        <div class="text-right">
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                                {{ $clinic->subscription->plan->name }}
                            </span>
                            @if($percentage >= 100)
                                <p class="text-red-600 font-semibold text-sm mt-1">LIMIT REACHED</p>
                            @elseif($percentage >= 80)
                                <p class="text-yellow-600 text-sm mt-1">{{ $maxPhotos - $currentCount }} slots remaining</p>
                            @endif
                        </div>
                    @else
                        <span class="text-red-600 font-semibold">No Active Subscription</span>
                    @endif
                </div>
            </div>

            <!-- Upload Form -->
            @if($clinic->canAddPhotos())
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Upload New Photos</h3>
                    
                    <!-- Preview Container -->
                    <div id="gallery-preview" class="mb-4 hidden">
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Preview:</h4>
                        <div id="preview-grid" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-2"></div>
                    </div>
                    
                    <form action="{{ route('admin.clinics.gallery.upload', $clinic) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Select Photos (Max 5MB each)
                            </label>
                            <input type="file" name="photos[]" id="gallery-photos-input" multiple accept="image/*" required
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <p class="text-xs text-gray-500 mt-1">
                                You can upload multiple images at once. Supported formats: JPEG, PNG, JPG, GIF
                            </p>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            <i class="fas fa-upload mr-2"></i>Upload Photos
                        </button>
                    </form>
                </div>

                <script>
                    document.getElementById('gallery-photos-input').addEventListener('change', function(e) {
                        const files = e.target.files;
                        const previewContainer = document.getElementById('gallery-preview');
                        const previewGrid = document.getElementById('preview-grid');
                        
                        // Clear previous previews
                        previewGrid.innerHTML = '';
                        
                        if (files.length > 0) {
                            previewContainer.classList.remove('hidden');
                            
                            Array.from(files).forEach((file, index) => {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    const div = document.createElement('div');
                                    div.className = 'relative';
                                    div.innerHTML = `
                                        <img src="${e.target.result}" alt="Preview ${index + 1}" class="w-full h-20 object-cover rounded border border-gray-300">
                                        <span class="absolute top-1 left-1 bg-black bg-opacity-50 text-white text-xs px-1 rounded">${index + 1}</span>
                                    `;
                                    previewGrid.appendChild(div);
                                }
                                reader.readAsDataURL(file);
                            });
                        } else {
                            previewContainer.classList.add('hidden');
                        }
                    });
                </script>
            @else
                <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-6 mb-6">
                    <p class="text-yellow-800">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Photo limit reached. Please upgrade the subscription plan or delete existing photos.
                    </p>
                </div>
            @endif

            <!-- Photo Gallery -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Gallery Photos</h3>
                
                @if($clinic->photos->count() > 0)
                    <div id="gallery-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($clinic->photos as $photo)
                            <div class="border rounded-lg overflow-hidden hover:shadow-lg transition" data-photo-id="{{ $photo->id }}">
                                <div class="relative">
                                    <img src="{{ Storage::url($photo->photo_path) }}" alt="{{ $photo->caption ?? 'Clinic photo' }}" 
                                         class="w-full h-48 object-cover">
                                    
                                    @if($photo->is_primary)
                                        <span class="absolute top-2 left-2 px-2 py-1 bg-green-600 text-white text-xs font-bold rounded">
                                            PRIMARY
                                        </span>
                                    @endif
                                    
                                    <div class="absolute top-2 right-2 flex space-x-1">
                                        <button onclick="deletePhoto({{ $clinic->id }}, {{ $photo->id }})" 
                                                class="px-2 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="p-4">
                                    <form action="{{ route('admin.clinics.gallery.update', [$clinic, $photo]) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        
                                        <div class="mb-3">
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Caption</label>
                                            <input type="text" name="caption" value="{{ $photo->caption }}" 
                                                   class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-indigo-500 focus:border-indigo-500">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Display Order</label>
                                            <input type="number" name="order" value="{{ $photo->order }}" min="0"
                                                   class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-indigo-500 focus:border-indigo-500">
                                        </div>
                                        
                                        <div class="flex items-center mb-3">
                                            <input type="checkbox" name="is_primary" value="1" {{ $photo->is_primary ? 'checked' : '' }}
                                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                            <label class="ml-2 text-sm text-gray-700">Set as Primary Photo</label>
                                        </div>
                                        
                                        <button type="submit" class="w-full px-3 py-1 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                                            Update Photo
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 text-gray-500">
                        <i class="fas fa-images text-6xl mb-4"></i>
                        <p class="text-lg">No photos in gallery yet.</p>
                        <p class="text-sm">Upload your first photo above to get started.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function deletePhoto(clinicId, photoId) {
            if (!confirm('Are you sure you want to delete this photo? This action cannot be undone.')) {
                return;
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/clinics/${clinicId}/gallery/${photoId}`;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            
            form.appendChild(csrfToken);
            form.appendChild(methodField);
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</x-app-layout>
