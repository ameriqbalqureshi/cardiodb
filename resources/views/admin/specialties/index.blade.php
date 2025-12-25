<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Specialties</h2>
            @role('admin')
                <a href="{{ route('admin.specialties.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded">New Specialty</a>
            @endrole
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8">
        @if(session('status'))
            <div class="mb-4 text-green-600">{{ session('status') }}</div>
        @endif

        <table class="w-full table-auto border-collapse">
            <thead>
                <tr class="text-left">
                    <th class="p-2">Name</th>
                    <th class="p-2">Slug</th>
                    <th class="p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($specialties as $s)
                    <tr>
                        <td class="p-2">{{ $s->name }}</td>
                        <td class="p-2">{{ $s->slug }}</td>
                        <td class="p-2">
                            @role('admin')
                                <a href="{{ route('admin.specialties.edit', $s) }}" class="text-blue-600 mr-2">Edit</a>
                                <form action="{{ route('admin.specialties.destroy', $s) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete specialty?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Delete</button>
                                </form>
                            @endrole
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $specialties->links() }}</div>
    </div>
</x-app-layout>
