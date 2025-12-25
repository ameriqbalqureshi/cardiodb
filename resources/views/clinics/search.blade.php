<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Find Healthcare Services') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search and Filters -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <form method="GET" action="{{ route('clinics.search') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Service Name Search -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Service Name</label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   value="{{ request('name') }}"
                                   placeholder="Search by hospital name..."
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Country Filter -->
                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                            <select name="country" 
                                    id="country"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Countries</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ request('country') == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- City Search -->
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                            <input type="text" 
                                   name="city" 
                                   id="city" 
                                   value="{{ request('city') }}"
                                   placeholder="Search by city..."
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- State Search -->
                        <div>
                            <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State/Province</label>
                            <input type="text" 
                                   name="state" 
                                   id="state" 
                                   value="{{ request('state') }}"
                                   placeholder="Search by state..."
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Service Filter -->
                        <div>
                            <label for="service" class="block text-sm font-medium text-gray-700 mb-1">Service</label>
                            <select name="service" 
                                    id="service"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Services</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ request('service') == $service->id ? 'selected' : '' }}>
                                        {{ $service->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Facility Type Filter -->
                        <div>
                            <label for="facility_type" class="block text-sm font-medium text-gray-700 mb-1">Facility Type</label>
                            <select name="facility_type" 
                                    id="facility_type"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Types</option>
                                <option value="hospital" {{ request('facility_type') == 'hospital' ? 'selected' : '' }}>Hospital</option>
                                <option value="clinic" {{ request('facility_type') == 'clinic' ? 'selected' : '' }}>Clinic</option>
                                <option value="diagnostic_center" {{ request('facility_type') == 'diagnostic_center' ? 'selected' : '' }}>Diagnostic Center</option>
                                <option value="imaging_center" {{ request('facility_type') == 'imaging_center' ? 'selected' : '' }}>Imaging Center</option>
                                <option value="laboratory" {{ request('facility_type') == 'laboratory' ? 'selected' : '' }}>Medical Laboratory</option>
                                <option value="rehabilitation_center" {{ request('facility_type') == 'rehabilitation_center' ? 'selected' : '' }}>Rehabilitation Center</option>
                                <option value="physiotherapy_center" {{ request('facility_type') == 'physiotherapy_center' ? 'selected' : '' }}>Physiotherapy Center</option>
                                <option value="biomedical_engineering" {{ request('facility_type') == 'biomedical_engineering' ? 'selected' : '' }}>Biomedical Engineering Services</option>
                                <option value="biomedical_sales" {{ request('facility_type') == 'biomedical_sales' ? 'selected' : '' }}>Biomedical Sales & Distribution</option>
                                <option value="medical_supplies" {{ request('facility_type') == 'medical_supplies' ? 'selected' : '' }}>Medical Supplies & Disposables</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3">
                        <button type="submit" 
                                class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Find Services
                        </button>
                        <a href="{{ route('clinics.search') }}" 
                           class="px-6 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Clear Filters
                        </a>
                    </div>
                </form>
            </div>

            <!-- Results Count -->
            <div class="mb-4">
                <p class="text-gray-600">
                    Showing {{ $clinics->firstItem() ?? 0 }} to {{ $clinics->lastItem() ?? 0 }} of {{ $clinics->total() }} healthcare services
                </p>
            </div>

            <!-- Results Grid -->
            @if($clinics->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($clinics as $clinic)
                        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                            @php
                                $displayPhoto = $clinic->primaryPhoto ?? $clinic->picture;
                            @endphp
                            @if($displayPhoto)
                                @if(is_object($displayPhoto))
                                    <img src="{{ Storage::url($displayPhoto->photo_path) }}" 
                                         alt="{{ $displayPhoto->caption ?? $clinic->name }}" 
                                         class="w-full h-48 object-cover">
                                @else
                                    <img src="{{ Storage::url($displayPhoto) }}" 
                                         alt="{{ $clinic->name }}" 
                                         class="w-full h-48 object-cover">
                                @endif
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-indigo-100 to-blue-100 flex items-center justify-center">
                                    <svg class="w-20 h-20 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="p-6">
                                <div class="flex items-start justify-between mb-2">
                                    <h3 class="text-lg font-semibold text-gray-900 flex-1">
                                        <a href="{{ route('clinics.show', $clinic) }}" class="hover:text-indigo-600">
                                            {{ $clinic->name }}
                                        </a>
                                    </h3>
                                    <div class="flex flex-col gap-1 ml-2">
                                        <span class="px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-700 whitespace-nowrap">
                                            {{ $clinic->getFacilityTypeLabel() }}
                                        </span>
                                        @if(!$clinic->hasActiveSubscription() || $clinic->hasExpiredSubscription())
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700 whitespace-nowrap font-semibold">
                                                ⚠ Expired
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if($clinic->specialization_focus)
                                    <p class="text-sm text-indigo-600 font-medium mb-2">{{ $clinic->specialization_focus }}</p>
                                @endif

                                <!-- Location -->
                                @if($clinic->city || $clinic->state || $clinic->country)
                                    <div class="flex items-start text-sm text-gray-600 mb-3">
                                        <svg class="w-4 h-4 mr-1 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span>
                                            @if($clinic->city){{ $clinic->city }}@endif
                                            @if($clinic->city && $clinic->state), @endif
                                            @if($clinic->state){{ $clinic->state }}@endif
                                            @if(($clinic->city || $clinic->state) && $clinic->country), @endif
                                            @if($clinic->country)
                                                <a href="{{ route('clinics.search', ['country' => $clinic->country->id]) }}" class="text-indigo-600 hover:text-indigo-800">
                                                    {{ $clinic->country->name }}
                                                </a>
                                            @endif
                                        </span>
                                    </div>
                                @endif

                                <!-- Address -->
                                @if($clinic->address)
                                    <div class="text-sm text-gray-600 mb-3">
                                        {{ Str::limit($clinic->address, 60) }}
                                    </div>
                                @endif

                                <!-- Phone -->
                                @if($clinic->phone)
                                    <div class="flex items-center text-sm text-gray-600 mb-3">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        {{ $clinic->phone }}
                                    </div>
                                @endif

                                <!-- Services -->
                                @if($clinic->services && $clinic->services->count() > 0)
                                    <div class="mb-3">
                                        <p class="text-xs text-gray-500 mb-1">Services:</p>
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($clinic->services->take(4) as $service)
                                                <a href="{{ route('clinics.search', ['service' => $service->id]) }}" class="text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 px-2 py-0.5 rounded-full transition">
                                                    {{ $service->name }}
                                                </a>
                                            @endforeach
                                            @if($clinic->services->count() > 4)
                                                <span class="text-xs text-gray-500">+{{ $clinic->services->count() - 4 }} more</span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <!-- Staff Count -->
                                <div class="text-sm text-gray-600 mb-3">
                                    <span class="font-medium text-indigo-600">{{ $clinic->users_count }}</span> medical professionals
                                </div>

                                <!-- Clinic Stats -->
                                <div class="flex items-center gap-3 mb-3 text-xs text-gray-500">
                                    @if($clinic->ranking_score > 0)
                                        <div class="flex items-center" title="Ranking Score">
                                            <svg class="w-3 h-3 mr-1 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            <span>{{ number_format($clinic->ranking_score, 0) }}</span>
                                        </div>
                                    @endif
                                    @if($clinic->view_count > 0)
                                        <div class="flex items-center" title="Page Views">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                            </svg>
                                            <span>{{ number_format($clinic->view_count) }} views</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- View Details Button -->
                                <a href="{{ route('clinics.show', $clinic) }}" 
                                   class="block w-full text-center px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                                    View Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $clinics->links() }}
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">No healthcare services found</h3>
                    <p class="mt-1 text-gray-500">Try adjusting your search filters.</p>
                    <div class="mt-6">
                        <a href="{{ route('clinics.search') }}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Clear All Filters
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
