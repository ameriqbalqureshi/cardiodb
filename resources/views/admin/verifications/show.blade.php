<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Review Verification</h2>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto py-8">
        <h1 class="text-xl font-semibold mb-4">{{ $profile->display_name ?? $profile->user->name }}</h1>

        <div class="mb-4">Submitted: {{ $profile->verification_requested_at?->toDateTimeString() }}</div>
        <div class="mb-4">Notes: {!! nl2br(e($profile->verification_notes)) !!}</div>

        @if($profile->verification_evidence)
            <div class="mb-4">
                <h3 class="font-medium">Evidence</h3>
                @if(\Illuminate\Support\Str::endsWith($profile->verification_evidence, ['.pdf']))
                    <a href="{{ Storage::url($profile->verification_evidence) }}" target="_blank">View PDF</a>
                @else
                    <img src="{{ Storage::url($profile->verification_evidence) }}" class="w-64 h-64 object-contain" />
                @endif
            </div>
        @endif

        <form action="{{ route('admin.verifications.approve', $profile) }}" method="POST" class="mb-2">
            @csrf
            <div class="mb-2">
                <label class="block text-sm font-medium">Admin notes (optional)</label>
                <textarea name="notes" class="mt-1 block w-full border rounded p-2"></textarea>
            </div>
            <button class="bg-green-600 text-white px-4 py-2 rounded">Approve</button>
        </form>

        <form action="{{ route('admin.verifications.reject', $profile) }}" method="POST">
            @csrf
            <div class="mb-2">
                <label class="block text-sm font-medium">Admin notes (optional)</label>
                <textarea name="notes" class="mt-1 block w-full border rounded p-2"></textarea>
            </div>
            <button class="bg-red-600 text-white px-4 py-2 rounded">Reject</button>
        </form>
    </div>
</x-app-layout>
