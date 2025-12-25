<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Healthcare Services</h2>
            @role('admin')
                <a href="{{ route('admin.clinics.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded">New Healthcare Service</a>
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
                    <th class="p-2">Location</th>
                    <th class="p-2">Country</th>
                    <th class="p-2">Staff</th>
                    <th class="p-2">Subscription</th>
                    <th class="p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clinics as $clinic)
                    @php
                        $subscription = $clinic->activeSubscription;
                        $plan = $subscription?->plan;
                    @endphp
                    <tr class="{{ $clinic->hasExpiredSubscription() ? 'bg-red-50' : '' }}">
                        <td class="p-2">
                            <a href="{{ route('clinics.show', $clinic) }}" class="text-indigo-600 hover:underline">
                                {{ $clinic->name }}
                            </a>
                        </td>
                        <td class="p-2">
                            @if($clinic->city || $clinic->state)
                                {{ $clinic->city }}@if($clinic->city && $clinic->state), @endif{{ $clinic->state }}
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="p-2">
                            {{ $clinic->country?->name ?? '-' }}
                        </td>
                        <td class="p-2">
                            {{ $clinic->users_count }}
                            @if($plan && $plan->max_staff)
                                <span class="text-xs text-gray-500">/{{ $plan->max_staff }}</span>
                            @endif
                        </td>
                        <td class="p-2">
                            @if($subscription)
                                <span class="text-xs px-2 py-1 rounded
                                    @if($subscription->status === 'active') bg-green-100 text-green-800
                                    @elseif($subscription->status === 'trial') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ $plan->name }}
                                </span>
                            @else
                                <span class="text-xs px-2 py-1 rounded bg-red-100 text-red-800">None</span>
                            @endif
                        </td>
                        <td class="p-2">
                            @role('admin')
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.clinics.edit', $clinic) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <a href="{{ route('admin.clinics.gallery', $clinic) }}" class="text-purple-600 hover:underline">Gallery</a>
                                    <a href="{{ route('admin.subscriptions.edit', $clinic) }}" class="text-green-600 hover:underline">Subscription</a>
                                    <form action="{{ route('admin.clinics.destroy', $clinic) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete clinic?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            @endrole
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $clinics->links() }}</div>
    </div>
</x-app-layout>
