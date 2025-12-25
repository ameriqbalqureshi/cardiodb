<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Countries Management') }}
            </h2>
            <a href="{{ route('admin.countries.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                Add New Country
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ __(ucfirst(str_replace('-', ' ', session('status')))) }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ISO2</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Profiles</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($countries as $country)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $country->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $country->code }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $country->iso2 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $country->phone_code ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $country->profiles()->count() }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <form action="{{ route('admin.countries.toggle-active', $country) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 rounded text-xs font-semibold {{ $country->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                {{ $country->is_active ? 'Active' : 'Inactive' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('admin.countries.edit', $country) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                        @if($country->profiles()->count() == 0)
                                            <form action="{{ route('admin.countries.destroy', $country) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this country?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $countries->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
