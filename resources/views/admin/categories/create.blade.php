<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Category') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf

                    <!-- Name -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
                        <input type="text" name="name" id="name" required
                               value="{{ old('name') }}"
                               class="w-full border-gray-300 rounded-lg @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="mb-6">
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">Slug (Optional)</label>
                        <input type="text" name="slug" id="slug"
                               value="{{ old('slug') }}"
                               class="w-full border-gray-300 rounded-lg @error('slug') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">Leave empty to auto-generate from name</p>
                        @error('slug')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="description" rows="3"
                                  class="w-full border-gray-300 rounded-lg @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Parent Category -->
                    <div class="mb-6">
                        <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-2">Parent Category</label>
                        <select name="parent_id" id="parent_id" class="w-full border-gray-300 rounded-lg">
                            <option value="">None (Root Category)</option>
                            @if(isset($parentCategory))
                                <option value="{{ $parentCategory->id }}" selected>{{ $parentCategory->getFullPath(' > ') }}</option>
                            @endif
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('parent_id') == $category->id || (isset($parentCategory) && $parentCategory->id == $category->id) ? 'selected' : '' }}>
                                    @if($category->depth > 0){{ str_repeat('  ', $category->depth) }}@endif{{ $category->indent }} {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Select a parent to create a subcategory, or leave empty for a root category</p>
                    </div>

                    <!-- Icon -->
                    <div class="mb-6">
                        <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">Icon (Optional)</label>
                        <input type="text" name="icon" id="icon"
                               value="{{ old('icon') }}"
                               class="w-full border-gray-300 rounded-lg"
                               placeholder="e.g., fa-heart, heroicon-heart">
                        <p class="mt-1 text-xs text-gray-500">CSS class for icon (Font Awesome, Heroicons, etc.)</p>
                    </div>

                    <!-- Sort Order -->
                    <div class="mb-6">
                        <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
                        <input type="number" name="sort_order" id="sort_order"
                               value="{{ old('sort_order', 0) }}"
                               class="w-full border-gray-300 rounded-lg"
                               min="0">
                    </div>

                    <!-- Active Status -->
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" checked
                                   class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Active</span>
                        </label>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Create Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
