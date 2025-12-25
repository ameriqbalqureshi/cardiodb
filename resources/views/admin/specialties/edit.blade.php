<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Specialty</h2>
            <a href="{{ route('admin.specialties.index') }}" class="text-sm text-gray-600">Back</a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto py-8">
        @role('admin')
            <h1 class="text-xl font-semibold mb-4">Edit Specialty</h1>
            <form action="{{ route('admin.specialties.update', $specialty) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium">Name</label>
                    <input name="name" value="{{ old('name', $specialty->name) }}" class="mt-1 block w-full border rounded p-2" required />
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">Slug</label>
                    <input name="slug" value="{{ old('slug', $specialty->slug) }}" class="mt-1 block w-full border rounded p-2" />
                </div>
                <div class="flex gap-3">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
                    <a href="{{ route('admin.specialties.index') }}" class="text-gray-600">Cancel</a>
                </div>
            </form>
        @else
            <div class="text-red-600">You do not have permission to edit specialties.</div>
            <a href="{{ route('dashboard') }}" class="text-gray-600">Return</a>
        @endrole
    </div>
</x-app-layout>
