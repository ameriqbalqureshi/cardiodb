<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Categories') }}
            </h2>
            <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Add Category
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if($categories->count() > 0)
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="space-y-4">
                        @foreach($categories as $category)
                            @include('admin.categories.partials.category-tree-item', ['category' => $category, 'depth' => 0])
                        @endforeach
                    </div>
                </div>
            @else
                <div class="bg-white shadow rounded-lg p-12 text-center">
                    <p class="text-gray-500 text-lg">No categories yet.</p>
                    <a href="{{ route('admin.categories.create') }}" class="inline-block mt-4 px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        Create First Category
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
