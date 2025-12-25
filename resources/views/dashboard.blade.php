<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Quick Stats -->
                @can('view connections')
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-indigo-100 rounded-full">
                                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm font-medium">My Network</h3>
                                <p class="text-2xl font-bold text-gray-900">{{ auth()->user()->connections()->count() }}</p>
                                <a href="{{ route('network.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">View connections →</a>
                            </div>
                        </div>
                    </div>
                @endcan

                @can('create posts')
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-full">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm font-medium">My Posts</h3>
                                <p class="text-2xl font-bold text-gray-900">{{ auth()->user()->posts()->count() }}</p>
                                <a href="{{ route('feed.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">View feed →</a>
                            </div>
                        </div>
                    </div>
                @endcan

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-gray-500 text-sm font-medium">Profile Status</h3>
                            @if(auth()->user()->profile && auth()->user()->profile->is_verified)
                                <p class="text-lg font-bold text-green-600">✓ Verified</p>
                            @else
                                <p class="text-lg font-bold text-yellow-600">Pending</p>
                            @endif
                            <a href="{{ route('surgeon.profile.show') }}" class="text-sm text-indigo-600 hover:text-indigo-800">View profile →</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @can('create posts')
                        <a href="{{ route('feed.index') }}" class="flex items-center p-4 border-2 border-indigo-200 rounded-lg hover:border-indigo-400 hover:shadow-md transition">
                            <svg class="w-6 h-6 text-indigo-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <div>
                                <div class="font-semibold">Create Post</div>
                                <div class="text-sm text-gray-600">Share an announcement or update</div>
                            </div>
                        </a>
                    @endcan

                    @can('send connection requests')
                        <a href="{{ route('network.suggestions') }}" class="flex items-center p-4 border-2 border-green-200 rounded-lg hover:border-green-400 hover:shadow-md transition">
                            <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                            <div>
                                <div class="font-semibold">Find Connections</div>
                                <div class="text-sm text-gray-600">Connect with other surgeons</div>
                            </div>
                        </a>
                    @endcan

                    <a href="{{ route('surgeon.profile.edit') }}" class="flex items-center p-4 border-2 border-blue-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                        <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <div>
                            <div class="font-semibold">Edit Profile</div>
                            <div class="text-sm text-gray-600">Update your information</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

