<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">User Management</h2>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8">
        <!-- Search & Filters -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <form method="GET" action="{{ route('admin.users.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search by Name or Email</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">System Role</label>
                        <select name="role" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Roles</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" @if(request('role') === $role->name) selected @endif>{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Professional Role</label>
                        <select name="professional_role" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Professional Roles</option>
                            @foreach($professionalRoles as $professionalRole)
                                <option value="{{ $professionalRole->id }}" @if(request('professional_role') == $professionalRole->id) selected @endif>{{ $professionalRole->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Status</option>
                            <option value="active" @if(request('status') === 'active') selected @endif>Active</option>
                            <option value="inactive" @if(request('status') === 'inactive') selected @endif>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center">
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition font-medium">Apply Filters</button>
                    <a href="{{ route('admin.users.index') }}" class="ml-3 text-indigo-600 hover:text-indigo-800 font-medium">Reset</a>
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Name</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Email</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Role</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Professional Role</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Verified</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Joined</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <a href="{{ route('admin.users.show', $user) }}" class="flex items-center hover:text-indigo-600 transition">
                                    @if($user->profile && $user->profile->profile_picture_thumb)
                                        <img src="{{ Storage::url($user->profile->profile_picture_thumb) }}" alt="{{ $user->name }}" class="w-8 h-8 rounded-full object-cover me-3 border border-gray-300">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-gray-200 me-3 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    @endif
                                    <span class="font-medium">{{ $user->name }}</span>
                                </a>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-sm">
                                @if($user->roles->count() > 0)
                                    <span class="inline-block px-2 py-1 rounded bg-blue-100 text-blue-800 text-xs font-medium">
                                        {{ ucfirst($user->roles->first()->name) }}
                                    </span>
                                @else
                                    <span class="text-gray-400 text-xs">No role</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($user->professionalRole)
                                    <span class="inline-block px-2 py-1 rounded bg-indigo-100 text-indigo-800 text-xs font-medium">
                                        {{ $user->professionalRole->name }}
                                    </span>
                                @else
                                    <span class="text-gray-400 text-xs">Not set</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($user->profile && $user->profile->is_verified)
                                    <span class="inline-block px-2 py-1 rounded bg-green-100 text-green-800 text-xs font-medium">✓ Verified</span>
                                @elseif($user->profile && $user->profile->verification_status === 'pending')
                                    <span class="inline-block px-2 py-1 rounded bg-yellow-100 text-yellow-800 text-xs font-medium">⏳ Pending</span>
                                @else
                                    <span class="text-gray-400 text-xs">Not verified</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($user->is_active)
                                    <span class="inline-block px-2 py-1 rounded bg-green-100 text-green-800 text-xs font-medium">Active</span>
                                @else
                                    <span class="inline-block px-2 py-1 rounded bg-red-100 text-red-800 text-xs font-medium">Disabled</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('admin.users.show', $user) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
