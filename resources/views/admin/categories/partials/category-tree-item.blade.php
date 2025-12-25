<div class="border rounded-lg p-4" style="margin-left: {{ $depth * 2 }}rem;">
    <div class="flex items-center justify-between">
        <div class="flex-1">
            <div class="flex items-center">
                @if($depth > 0)
                    <span class="text-gray-400 mr-2">{{ str_repeat('└─ ', 1) }}</span>
                @endif
                <h3 class="text-lg font-semibold {{ $category->is_active ? '' : 'text-gray-400' }}">
                    {{ $category->name }}
                    @if(!$category->is_active)
                        <span class="text-xs text-red-600">(Inactive)</span>
                    @endif
                </h3>
            </div>
            @if($category->description)
                <p class="text-sm text-gray-600 mt-1 {{ $depth > 0 ? 'ml-6' : '' }}">{{ $category->description }}</p>
            @endif
            <p class="text-xs text-gray-500 mt-2 {{ $depth > 0 ? 'ml-6' : '' }}">
                <span class="font-medium">{{ $category->getDocumentCount() }}</span> direct documents
                @if($category->hasChildren())
                    · <span class="font-medium">{{ $category->getTotalDocumentCount() }}</span> total (with subcategories)
                @endif
            </p>
            @if($depth > 0)
                <p class="text-xs text-indigo-600 mt-1 ml-6">
                    Path: {{ $category->getFullPath(' > ') }}
                </p>
            @endif
        </div>

        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.categories.create', ['parent_id' => $category->id]) }}" 
               class="px-3 py-1 text-sm bg-gray-100 text-gray-700 rounded hover:bg-gray-200"
               title="Add subcategory">
                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Sub
            </a>
            <a href="{{ route('admin.categories.edit', $category->id) }}" 
               class="px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded hover:bg-blue-200">
                Edit
            </a>
            <form action="{{ route('admin.categories.toggle-active', $category->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-3 py-1 text-sm {{ $category->is_active ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }} rounded hover:opacity-80">
                    {{ $category->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
            @if(!$category->hasChildren() && !$category->documents()->exists())
                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline"
                      onsubmit="return confirm('Delete this category? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1 text-sm bg-red-100 text-red-700 rounded hover:bg-red-200">
                        Delete
                    </button>
                </form>
            @elseif($category->hasChildren() || $category->documents()->exists())
                <span class="px-3 py-1 text-xs text-gray-400 italic" title="Cannot delete: has {{ $category->hasChildren() ? 'subcategories' : 'documents' }}">
                    In Use
                </span>
            @endif
        </div>
    </div>

    <!-- Recursively render children -->
    @if($category->children->count() > 0)
        <div class="mt-4 space-y-3">
            @foreach($category->children as $child)
                @include('admin.categories.partials.category-tree-item', ['category' => $child, 'depth' => $depth + 1])
            @endforeach
        </div>
    @endif
</div>
