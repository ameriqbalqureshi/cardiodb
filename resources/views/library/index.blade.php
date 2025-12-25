<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Library') }}
            </h2>
            @auth
                <a href="{{ route('my-library.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    My Documents
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search & Filter Bar -->
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('library.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Search -->
                        <div class="md:col-span-2">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Search documents..." 
                                class="w-full border-gray-300 rounded-lg">
                        </div>

                        <!-- Type Filter -->
                        <div>
                            <select name="type" class="w-full border-gray-300 rounded-lg">
                                <option value="">All Types</option>
                                @foreach($fileTypes as $type)
                                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sort -->
                        <div>
                            <select name="sort" class="w-full border-gray-300 rounded-lg">
                                <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Recent</option>
                                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Popular</option>
                                <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Title A-Z</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Search
                        </button>
                        <a href="{{ route('library.index') }}" class="text-gray-600 hover:text-gray-800">Clear Filters</a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Categories Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white shadow rounded-lg p-6">
                        <h3 class="font-semibold text-lg mb-4">Categories</h3>
                        <ul class="space-y-2">
                            <li>
                                <a href="{{ route('library.index') }}" class="text-gray-700 hover:text-indigo-600 {{ !request('category') ? 'font-semibold text-indigo-600' : '' }}">
                                    All Documents
                                </a>
                            </li>
                            @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('library.category', $category->slug) }}" 
                                       class="text-gray-700 hover:text-indigo-600 {{ request('category') == $category->slug ? 'font-semibold text-indigo-600' : '' }}">
                                        {{ $category->name }}
                                        <span class="text-gray-500 text-sm">({{ $category->getDocumentCount() }})</span>
                                    </a>
                                    @if($category->children->count() > 0)
                                        <ul class="ml-4 mt-2 space-y-1">
                                            @foreach($category->children as $child)
                                                <li>
                                                    <a href="{{ route('library.category', $child->slug) }}" 
                                                       class="text-sm text-gray-600 hover:text-indigo-600">
                                                        {{ $child->name }} ({{ $child->getDocumentCount() }})
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Documents Grid -->
                <div class="lg:col-span-3">
                    @if($documents->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($documents as $document)
                                <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition">
                                    <!-- Thumbnail -->
                                    <a href="{{ route('library.show', $document->slug) }}">
                                        <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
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

                                        <h3 class="font-semibold text-lg mb-2">
                                            <a href="{{ route('library.show', $document->slug) }}" class="hover:text-indigo-600">
                                                {{ Str::limit($document->title, 50) }}
                                            </a>
                                        </h3>

                                        <p class="text-sm text-gray-600 mb-3">
                                            {{ Str::limit($document->description, 80) }}
                                        </p>

                                        <div class="flex items-center justify-between mb-3">
                                            <a href="{{ route('surgeon.profile.show', $document->user) }}" class="flex items-center space-x-2 hover:opacity-80 transition">
                                                @if($document->user->profile && $document->user->profile->profile_picture_thumb)
                                                    <img src="{{ asset('storage/' . $document->user->profile->profile_picture_thumb) }}" 
                                                         alt="{{ $document->user->name }}"
                                                         class="w-6 h-6 rounded-full object-cover">
                                                @else
                                                    <div class="w-6 h-6 rounded-full bg-gray-300 flex items-center justify-center">
                                                        <span class="text-xs text-gray-600 font-semibold">{{ substr($document->user->name, 0, 1) }}</span>
                                                    </div>
                                                @endif
                                                <span class="text-xs text-gray-600 hover:text-indigo-600">{{ Str::limit($document->user->name, 20) }}</span>
                                            </a>
                                            <span class="text-xs text-gray-500">{{ $document->download_count }} downloads</span>
                                        </div>

                                        <div class="pt-3 border-t">
                                            <a href="{{ route('library.download', $document->id) }}" 
                                               class="block text-center px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                                Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $documents->links() }}
                        </div>
                    @else
                        <div class="bg-white shadow rounded-lg p-12 text-center">
                            <p class="text-gray-500 text-lg">No documents found.</p>
                            @auth
                                <a href="{{ route('my-library.create') }}" class="inline-block mt-4 px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                    Upload First Document
                                </a>
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
