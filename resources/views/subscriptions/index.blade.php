<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Subscription Plans') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Current Subscriptions -->
            @if($userClinics->count() > 0)
                <div class="mb-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Your Healthcare Service Subscriptions</h3>
                        
                        <div class="space-y-4">
                            @foreach($userClinics as $clinic)
                                @php
                                    $activeSubscription = $clinic->subscriptions()
                                        ->where('status', 'active')
                                        ->orWhere('status', 'trial')
                                        ->first();
                                @endphp
                                
                                <div class="border rounded-lg p-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-semibold text-lg">{{ $clinic->name }}</h4>
                                            <p class="text-sm text-gray-600">{{ $clinic->city }}, {{ $clinic->country->name ?? '' }}</p>
                                            
                                            @if($activeSubscription)
                                                <div class="mt-2">
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                                        @if($activeSubscription->status === 'active') bg-green-100 text-green-800
                                                        @elseif($activeSubscription->status === 'trial') bg-blue-100 text-blue-800
                                                        @else bg-gray-100 text-gray-800
                                                        @endif">
                                                        {{ ucfirst($activeSubscription->status) }}: {{ $activeSubscription->plan->name }}
                                                    </span>
                                                    
                                                    @if($activeSubscription->status === 'trial')
                                                        <p class="text-sm text-gray-600 mt-1">
                                                            Trial ends: {{ $activeSubscription->trial_ends_at->format('M d, Y') }}
                                                        </p>
                                                    @endif
                                                </div>
                                            @else
                                                <p class="text-sm text-gray-500 mt-2">No active subscription</p>
                                            @endif
                                        </div>
                                        
                                        <div class="flex gap-2">
                                            @if($activeSubscription)
                                                <form method="POST" action="{{ route('subscriptions.cancel', $activeSubscription) }}" 
                                                      onsubmit="return confirm('Are you sure you want to cancel this subscription?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-sm text-red-600 hover:text-red-800">
                                                        Cancel
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Available Plans -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-6 text-center">Choose Your Plan</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($plans as $plan)
                            <div class="border rounded-lg p-6 relative
                                @if($plan->is_popular) ring-2 ring-blue-500 @endif">
                                
                                @if($plan->is_popular)
                                    <div class="absolute top-0 right-0 bg-blue-500 text-white text-xs px-3 py-1 rounded-bl-lg rounded-tr-lg">
                                        POPULAR
                                    </div>
                                @endif

                                <div class="text-center mb-4">
                                    <h4 class="text-xl font-bold">{{ $plan->name }}</h4>
                                    <div class="mt-2">
                                        @if($plan->isFree())
                                            <span class="text-3xl font-bold">Free</span>
                                        @else
                                            <span class="text-3xl font-bold">${{ number_format($plan->price, 0) }}</span>
                                            <span class="text-gray-600">/month</span>
                                        @endif
                                    </div>
                                    
                                    @if(!$plan->isFree() && $plan->annual_price)
                                        <p class="text-sm text-gray-600 mt-1">
                                            or ${{ number_format($plan->annual_price, 0) }}/year (save 2 months!)
                                        </p>
                                    @endif
                                </div>

                                <p class="text-sm text-gray-600 mb-4">{{ $plan->description }}</p>

                                <ul class="space-y-2 mb-6">
                                    @foreach($plan->featureList as $feature)
                                        <li class="flex items-start text-sm">
                                            <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $feature }}
                                        </li>
                                    @endforeach
                                </ul>

                                <a href="{{ route('subscriptions.show', $plan) }}" 
                                   class="block w-full text-center px-4 py-2 rounded-md
                                   @if($plan->is_popular) bg-blue-600 text-white hover:bg-blue-700 
                                   @else bg-gray-200 text-gray-800 hover:bg-gray-300 @endif">
                                    Select Plan
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
