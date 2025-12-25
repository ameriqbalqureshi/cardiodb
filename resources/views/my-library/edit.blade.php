<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Document') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">
                <form action="{{ route('my-library.update', $document->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Title -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                        <input type="text" name="title" id="title" required
                               value="{{ old('title', $document->title) }}"
                               class="w-full border-gray-300 rounded-lg @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="description" rows="4"
                                  class="w-full border-gray-300 rounded-lg @error('description') border-red-500 @enderror">{{ old('description', $document->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- File Info (non-editable) -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Current File</label>
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm"><strong>Filename:</strong> {{ $document->file_name }}</p>
                            <p class="text-sm"><strong>Size:</strong> {{ $document->getFormattedSize() }}</p>
                            <p class="text-sm text-gray-600 mt-2">To change the file, please delete this document and upload a new one.</p>
                        </div>
                    </div>

                    <!-- File Type -->
                    <div class="mb-6">
                        <label for="file_type" class="block text-sm font-medium text-gray-700 mb-2">Document Type *</label>
                        <select name="file_type" id="file_type" required
                                class="w-full border-gray-300 rounded-lg @error('file_type') border-red-500 @enderror">
                            @foreach($fileTypes as $type)
                                <option value="{{ $type }}" {{ old('file_type', $document->file_type) == $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('file_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Categories -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Categories * (Select at least one)</label>
                        <div class="border border-gray-300 rounded-lg p-4 max-h-64 overflow-y-auto @error('categories') border-red-500 @enderror">
                            @php
                                $selectedCategories = old('categories', $document->categories->pluck('id')->toArray());
                            @endphp
                            @foreach($categories as $category)
                                <div class="mb-3">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                                               {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                        <span class="ml-2 font-semibold">{{ $category->name }}</span>
                                    </label>
                                    
                                    @if($category->children->count() > 0)
                                        <div class="ml-6 mt-2 space-y-2">
                                            @foreach($category->children as $child)
                                                <label class="flex items-center">
                                                    <input type="checkbox" name="categories[]" value="{{ $child->id }}"
                                                           {{ in_array($child->id, $selectedCategories) ? 'checked' : '' }}
                                                           class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                    <span class="ml-2 text-sm">{{ $child->name }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @error('categories')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Visibility -->
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_public" value="1" 
                                   {{ old('is_public', $document->is_public) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Make this document publicly accessible</span>
                        </label>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('my-library.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Update Document
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
