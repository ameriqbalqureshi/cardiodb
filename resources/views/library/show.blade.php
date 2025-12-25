<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $document->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
                    <!-- Thumbnail -->
                    <div class="md:col-span-1">
                        <div class="bg-gray-200 rounded-lg overflow-hidden">
                            <img src="{{ $document->getThumbnailUrl() }}" 
                                 alt="{{ $document->title }}"
                                 class="w-full h-auto">
                        </div>

                        <!-- Download Button -->
                        <a href="{{ route('library.download', $document->id) }}" 
                           class="block mt-4 px-6 py-3 bg-indigo-600 text-white text-center rounded-lg hover:bg-indigo-700 font-semibold">
                            <svg class="inline-block w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Download
                        </a>

                        <!-- Document Info -->
                        <div class="mt-6 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Type:</span>
                                <span class="font-semibold">{{ ucfirst($document->file_type) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Size:</span>
                                <span class="font-semibold">{{ $document->getFormattedSize() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Downloads:</span>
                                <span class="font-semibold">{{ $document->download_count }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Uploaded:</span>
                                <span class="font-semibold">{{ $document->published_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="md:col-span-2">
                        <h1 class="text-2xl font-bold mb-4">{{ $document->title }}</h1>

                        <!-- Categories -->
                        @if($document->categories->count() > 0)
                            <div class="mb-4">
                                @foreach($document->categories as $category)
                                    <a href="{{ route('library.category', $category->slug) }}" 
                                       class="inline-block px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm mr-2 mb-2 hover:bg-gray-200">
                                        {{ $category->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <!-- Description -->
                        <div class="prose max-w-none mb-6">
                            <h3 class="text-lg font-semibold mb-2">Description</h3>
                            <p class="text-gray-700 whitespace-pre-line">{{ $document->description ?? 'No description provided.' }}</p>
                        </div>

                        <!-- Uploader Info -->
                        <div class="border-t pt-4">
                            <h3 class="text-sm font-semibold text-gray-600 mb-2">Uploaded by</h3>
                            <a href="{{ route('surgeon.profile.show', $document->user) }}" class="flex items-center group hover:bg-gray-50 p-2 -ml-2 rounded transition">
                                @if($document->user->profile && $document->user->profile->profile_picture)
                                    <img src="{{ asset('storage/' . $document->user->profile->profile_picture_thumb) }}" 
                                         alt="{{ $document->user->name }}"
                                         class="w-12 h-12 rounded-full mr-3">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                        <span class="text-gray-600 font-semibold">{{ substr($document->user->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-semibold group-hover:text-indigo-600 transition">{{ $document->user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $document->user->getUserRoleName() }}</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Documents -->
            @if($relatedDocuments->count() > 0)
                <div class="mt-8">
                    <h3 class="text-xl font-bold mb-4">Related Documents</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($relatedDocuments as $related)
                            <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition">
                                <a href="{{ route('library.show', $related->slug) }}">
                                    <div class="h-32 bg-gray-200 flex items-center justify-center overflow-hidden">
                                        <img src="{{ $related->getThumbnailUrl() }}" 
                                             alt="{{ $related->title }}"
                                             class="w-full h-full object-cover">
                                    </div>
                                </a>
                                <div class="p-4">
                                    <h4 class="font-semibold mb-2">
                                        <a href="{{ route('library.show', $related->slug) }}" class="hover:text-indigo-600">
                                            {{ Str::limit($related->title, 40) }}
                                        </a>
                                    </h4>
                                    <p class="text-xs text-gray-500">{{ $related->download_count }} downloads</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
