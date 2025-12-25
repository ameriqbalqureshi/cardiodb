<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Verification Requests</h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8">
        @if(session('status'))
            <div class="mb-4 text-green-600">{{ session('status') }}</div>
        @endif

        <table class="w-full table-auto border-collapse">
            <thead>
                <tr class="text-left">
                    <th class="p-2">Surgeon</th>
                    <th class="p-2">Requested At</th>
                    <th class="p-2">Status</th>
                    <th class="p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($profiles as $profile)
                    <tr>
                        <td class="p-2">{{ $profile->display_name ?? $profile->user->name }}</td>
                        <td class="p-2">{{ $profile->verification_requested_at?->toDateTimeString() }}</td>
                        <td class="p-2">{{ $profile->verification_status }}</td>
                        <td class="p-2">
                            <a href="{{ route('admin.verifications.show', $profile) }}" class="text-blue-600 mr-2">Review</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $profiles->links() }}</div>
    </div>
</x-app-layout>
