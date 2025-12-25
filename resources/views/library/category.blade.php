<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $category->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <div class="bg-white shadow rounded-lg p-4 mb-6">
                <nav class="text-sm">
                    <a href="{{ route('library.index') }}" class="text-indigo-600 hover:text-indigo-800">Library</a>
                    @foreach($category->getAncestors() as $ancestor)
                        <span class="mx-2 text-gray-400">/</span>
                        <a href="{{ route('library.category', $ancestor->slug) }}" class="text-indigo-600 hover:text-indigo-800">
                            {{ $ancestor->name }}
                        </a>
                    @endforeach
                    <span class="mx-2 text-gray-400">/</span>
                    <span class="text-gray-700">{{ $category->name }}</span>
                </nav>
            </div>

            <!-- Category Info -->
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h1 class="text-2xl font-bold mb-2">{{ $category->name }}</h1>
                @if($category->description)
                    <p class="text-gray-600">{{ $category->description }}</p>
                @endif
                <p class="text-sm text-gray-500 mt-2">{{ $documents->total() }} documents in this category</p>
            </div>

            <!-- Subcategories -->
            @if($category->children->count() > 0)
                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <h3 class="font-semibold text-lg mb-4">Subcategories</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($category->children as $child)
                            <a href="{{ route('library.category', $child->slug) }}" 
                               class="p-4 border rounded-lg hover:border-indigo-600 hover:bg-indigo-50 transition">
                                <h4 class="font-semibold">{{ $child->name }}</h4>
                                <p class="text-sm text-gray-500">{{ $child->getDocumentCount() }} documents</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Documents -->
            @if($documents->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($documents as $document)
                        <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition">
                            <a href="{{ route('library.show', $document->slug) }}">
                                <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
                                    <img src="{{ $document->getThumbnailUrl() }}" 
                                         alt="{{ $document->title }}"
                                         class="w-full h-full object-cover">
                                </div>
                            </a>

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

                                <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                                    <span>{{ $document->user->name }}</span>
                                    <span>{{ $document->download_count }} downloads</span>
                                </div>

                                <a href="{{ route('library.download', $document->id) }}" 
                                   class="block text-center px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                    Download
                                </a>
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
                    <p class="text-gray-500 text-lg">No documents in this category yet.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
