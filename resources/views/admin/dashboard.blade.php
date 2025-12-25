<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Users Management -->
            <a href="{{ route('admin.users.index') }}" class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-indigo-600">
                <div class="flex items-center mb-4">
                    <svg class="w-8 h-8 text-indigo-600 me-3" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM9 10a3 3 0 11-6 0 3 3 0 016 0zM12.75 12a.75.75 0 110-1.5A.75.75 0 0112.75 12zM4.5 20H1a1 1 0 01-1-1v-2a6 6 0 0112 0v2a1 1 0 01-1 1H4.5z" />
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-900">User Management</h3>
                </div>
                <p class="text-gray-600 text-sm">Manage user accounts, verify profiles, enable/disable access, and assign roles.</p>
            </a>

            <!-- Verification Requests -->
            <a href="{{ route('admin.verifications.index') }}" class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-yellow-600">
                <div class="flex items-center mb-4">
                    <svg class="w-8 h-8 text-yellow-600 me-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-900">Verification Requests</h3>
                </div>
                <p class="text-gray-600 text-sm">Review and approve surgeon verification requests and credentials.</p>
            </a>

            <!-- Clinics Management -->
            <a href="{{ route('admin.clinics.index') }}" class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-blue-600">
                <div class="flex items-center mb-4">
                    <svg class="w-8 h-8 text-blue-600 me-3" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-900">Clinics</h3>
                </div>
                <p class="text-gray-600 text-sm">Create and manage hospital and clinic information in the directory.</p>
            </a>

            <!-- Specialties Management -->
            <a href="{{ route('admin.specialties.index') }}" class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-green-600">
                <div class="flex items-center mb-4">
                    <svg class="w-8 h-8 text-green-600 me-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V8zm0 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2zm0 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z" clip-rule="evenodd" />
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-900">Specialties</h3>
                </div>
                <p class="text-gray-600 text-sm">Manage surgical specialties and medical expertise categories.</p>
            </a>

            <!-- Professional Roles Management -->
            <a href="{{ route('admin.professional-roles.index') }}" class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-purple-600">
                <div class="flex items-center mb-4">
                    <svg class="w-8 h-8 text-purple-600 me-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd" />
                        <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z" />
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-900">Professional Roles</h3>
                </div>
                <p class="text-gray-600 text-sm">Manage professional roles like surgeon, cardiologist, nurse, perfusionist, etc.</p>
            </a>
        </div>
    </div>
</x-app-layout>
