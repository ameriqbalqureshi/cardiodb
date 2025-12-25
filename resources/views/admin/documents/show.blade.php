<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Document Details') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Thumbnail -->
                    <div>
                        <img src="{{ $document->getThumbnailUrl() }}" alt="{{ $document->title }}" class="w-full rounded">
                        
                        <div class="mt-4 space-y-2">
                            <a href="{{ route('library.download', $document->id) }}" 
                               class="block text-center px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                Download File
                            </a>
                            
                            @if(!$document->is_approved)
                                <form action="{{ route('admin.documents.approve', $document->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                        Approve Document
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.documents.reject', $document->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                                        Unapprove
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('admin.documents.edit', $document->id) }}" 
                               class="block text-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Edit Document
                            </a>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="md:col-span-2 space-y-4">
                        <div>
                            <h3 class="text-2xl font-bold">{{ $document->title }}</h3>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div><strong>Type:</strong> {{ ucfirst($document->file_type) }}</div>
                            <div><strong>Size:</strong> {{ $document->getFormattedSize() }}</div>
                            <div><strong>Downloads:</strong> {{ $document->download_count }}</div>
                            <div><strong>Uploaded:</strong> {{ $document->created_at->format('M d, Y H:i') }}</div>
                            <div><strong>Status:</strong> 
                                @if($document->is_approved)
                                    <span class="text-green-600">Approved</span>
                                @else
                                    <span class="text-yellow-600">Pending</span>
                                @endif
                            </div>
                            <div><strong>Visibility:</strong> 
                                @if($document->is_public)
                                    <span class="text-green-600">Public</span>
                                @else
                                    <span class="text-gray-600">Private</span>
                                @endif
                            </div>
                        </div>

                        <div>
                            <strong>Categories:</strong>
                            <div class="mt-2">
                                @foreach($document->categories as $category)
                                    <span class="inline-block px-3 py-1 bg-gray-100 rounded-full text-sm mr-2 mb-2">
                                        {{ $category->getFullPath() }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <strong>Description:</strong>
                            <p class="mt-2 text-gray-700 whitespace-pre-line">{{ $document->description ?? 'No description provided.' }}</p>
                        </div>

                        <div class="border-t pt-4">
                            <strong>Uploaded by:</strong>
                            <div class="mt-2">
                                <p>{{ $document->user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $document->user->email }}</p>
                                <p class="text-sm text-gray-600">{{ $document->user->getUserRoleName() }}</p>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <strong>File Information:</strong>
                            <div class="mt-2 text-sm text-gray-600">
                                <p><strong>Original Filename:</strong> {{ $document->file_name }}</p>
                                <p><strong>MIME Type:</strong> {{ $document->mime_type }}</p>
                                <p><strong>Storage Path:</strong> {{ $document->file_path }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t flex justify-between">
                    <a href="{{ route('admin.documents.index') }}" class="text-indigo-600 hover:text-indigo-800">
                        ← Back to Documents
                    </a>
                    
                    <form action="{{ route('admin.documents.destroy', $document->id) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this document?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">
                            Delete Document
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
