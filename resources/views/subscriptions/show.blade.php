<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Subscribe to') }} {{ $plan->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Plan Details -->
                    <div class="mb-8 text-center">
                        <h3 class="text-2xl font-bold mb-2">{{ $plan->name }}</h3>
                        <div class="text-4xl font-bold mb-2">
                            @if($plan->isFree())
                                Free
                            @else
                                ${{ number_format($plan->price, 0) }}
                                <span class="text-lg text-gray-600">/month</span>
                            @endif
                        </div>
                        <p class="text-gray-600">{{ $plan->description }}</p>
                    </div>

                    <!-- Features -->
                    <div class="mb-8">
                        <h4 class="font-semibold text-lg mb-4">What's Included:</h4>
                        <div class="grid md:grid-cols-2 gap-4">
                            @foreach($plan->features as $feature)
                                <div class="flex items-start">
                                    <svg class="w-6 h-6 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>{{ $feature }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Plan Limits -->
                    <div class="mb-8 bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold mb-3">Plan Limits:</h4>
                        <div class="grid md:grid-cols-3 gap-4 text-sm">
                            <div>
                                <span class="text-gray-600">Staff Members:</span>
                                <span class="font-semibold ml-2">{{ $plan->max_staff ?? 'Unlimited' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Services:</span>
                                <span class="font-semibold ml-2">{{ $plan->max_services ?? 'Unlimited' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Photos:</span>
                                <span class="font-semibold ml-2">{{ $plan->max_photos ?? 'Unlimited' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Select Clinic -->
                    @if($userClinics->count() > 0)
                        <form method="POST" action="{{ route('subscriptions.subscribe', $plan) }}">
                            @csrf
                            
                            <div class="mb-6">
                                <label for="clinic_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Select Healthcare Service to Subscribe
                                </label>
                                <select name="clinic_id" id="clinic_id" required
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">-- Choose a healthcare service --</option>
                                    @foreach($userClinics as $clinic)
                                        @php
                                            $hasActive = $clinic->subscriptions()
                                                ->whereIn('status', ['active', 'trial'])
                                                ->exists();
                                        @endphp
                                        <option value="{{ $clinic->id }}" @if($hasActive) disabled @endif>
                                            {{ $clinic->name }} ({{ $clinic->city }})
                                            @if($hasActive) - Already subscribed @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('clinic_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            @if(!$plan->isFree())
                                <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <h5 class="font-semibold text-blue-900 mb-2">30-Day Free Trial</h5>
                                    <p class="text-sm text-blue-800">
                                        Start your {{ $plan->name }} subscription with a 30-day free trial. 
                                        No payment required now. You'll be prompted to add payment details before the trial ends.
                                    </p>
                                </div>
                            @endif

                            <div class="flex gap-4">
                                <a href="{{ route('subscriptions.index') }}" 
                                   class="flex-1 text-center px-6 py-3 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                                    Cancel
                                </a>
                                <button type="submit" 
                                        class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                    @if($plan->isFree())
                                        Subscribe Now
                                    @else
                                        Start Free Trial
                                    @endif
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
                            <p class="text-yellow-800 mb-3">You need to create a clinic first before subscribing.</p>
                            <a href="{{ route('admin.clinics.create') }}" 
                               class="inline-block px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                Create a Clinic
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
