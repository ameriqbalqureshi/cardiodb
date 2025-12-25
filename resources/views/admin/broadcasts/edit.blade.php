<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Email Broadcast') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.broadcasts.update', $broadcast) }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')

                    @if($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Subject -->
                    <div class="mb-4">
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject', $broadcast->subject) }}" 
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                    </div>

                    <!-- Message -->
                    <div class="mb-4">
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                        <textarea name="message" id="message" rows="10" 
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('message', $broadcast->message) }}</textarea>
                        <p class="mt-1 text-sm text-gray-500">Use the rich text editor to format your message with images, links, and formatting.</p>
                    </div>

                    <!-- Recipient Type -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Send To</label>
                        <div class="space-y-2">
                            <label class="inline-flex items-center">
                                <input type="radio" name="recipient_type" value="all" 
                                       {{ old('recipient_type', $broadcast->recipient_type) === 'all' ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       onchange="toggleRecipientSelection(this)">
                                <span class="ml-2">All Users</span>
                            </label>
                            <label class="inline-flex items-center ml-6">
                                <input type="radio" name="recipient_type" value="role" 
                                       {{ old('recipient_type', $broadcast->recipient_type) === 'role' ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       onchange="toggleRecipientSelection(this)">
                                <span class="ml-2">Specific Professional Roles</span>
                            </label>
                            <label class="inline-flex items-center ml-6">
                                <input type="radio" name="recipient_type" value="user" 
                                       {{ old('recipient_type', $broadcast->recipient_type) === 'user' ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       onchange="toggleRecipientSelection(this)">
                                <span class="ml-2">Single User</span>
                            </label>
                        </div>
                    </div>

                    <!-- Professional Roles -->
                    <div id="role-selection" class="mb-6 {{ old('recipient_type', $broadcast->recipient_type) === 'role' ? '' : 'hidden' }}">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Professional Roles</label>
                        <div class="space-y-2 max-h-64 overflow-y-auto border border-gray-300 rounded-md p-3">
                            @foreach($professionalRoles as $role)
                                <label class="flex items-center">
                                    <input type="checkbox" name="role_ids[]" value="{{ $role->id }}"
                                           {{ in_array($role->id, old('role_ids', $broadcast->recipient_criteria['role_ids'] ?? [])) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <span class="ml-2 text-sm">{{ $role->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Single User Selection -->
                    <div id="user-selection" class="mb-6 {{ old('recipient_type', $broadcast->recipient_type) === 'user' ? '' : 'hidden' }}">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select User</label>
                        <select name="user_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select a user...</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $broadcast->recipient_criteria['user_id'] ?? null) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Resend Option -->
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="resend" value="1" 
                                   {{ old('resend') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <span class="ml-2 text-sm font-medium text-gray-700">Resend email after updating</span>
                        </label>
                        <p class="mt-1 ml-6 text-sm text-gray-500">Check this to send the updated broadcast to recipients again.</p>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('admin.broadcasts.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                            Update Broadcast
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleRecipientSelection(radio) {
            const roleSelection = document.getElementById('role-selection');
            const userSelection = document.getElementById('user-selection');
            
            roleSelection.classList.add('hidden');
            userSelection.classList.add('hidden');
            
            if (radio.value === 'role' && radio.checked) {
                roleSelection.classList.remove('hidden');
            } else if (radio.value === 'user' && radio.checked) {
                userSelection.classList.remove('hidden');
            }
        }
    </script>
</x-app-layout>
