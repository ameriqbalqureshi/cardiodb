<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Subscription Plans</h2>
            <a href="{{ route('admin.subscription-plans.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                <i class="fas fa-plus mr-2"></i>Add New Plan
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('status'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($plans as $plan)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden {{ $plan->is_popular ? 'ring-2 ring-indigo-600' : '' }}">
                        @if($plan->is_popular)
                            <div class="bg-indigo-600 text-white text-center py-2 text-sm font-semibold">
                                MOST POPULAR
                            </div>
                        @endif
                        
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900">{{ $plan->name }}</h3>
                                    <p class="text-sm text-gray-600 mt-1">{{ ucfirst($plan->entity_type) }} Plan</p>
                                </div>
                                @if(!$plan->is_active)
                                    <span class="px-2 py-1 bg-gray-200 text-gray-700 text-xs rounded">Inactive</span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <span class="text-4xl font-bold text-gray-900">{{ $plan->currency }} {{ number_format($plan->price, 2) }}</span>
                                <span class="text-gray-600">/{{ $plan->billing_cycle_days }} days</span>
                            </div>

                            @if($plan->annual_price)
                                <div class="mb-4 text-sm text-gray-600">
                                    Annual: {{ $plan->currency }} {{ number_format($plan->annual_price, 2) }}
                                </div>
                            @endif

                            @if($plan->trial_days)
                                <div class="mb-4">
                                    <span class="inline-block px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full">
                                        {{ $plan->trial_days }} days free trial
                                    </span>
                                </div>
                            @endif

                            @if($plan->description)
                                <p class="text-gray-600 mb-4 text-sm">{{ $plan->description }}</p>
                            @endif

                            <div class="space-y-2 mb-6">
                                <h4 class="font-semibold text-gray-900 text-sm">Features:</h4>
                                <ul class="space-y-2">
                                    @if($plan->max_staff)
                                        <li class="text-sm text-gray-700">
                                            <i class="fas fa-check text-green-600 mr-2"></i>
                                            {{ $plan->max_staff == 999999 ? 'Unlimited' : $plan->max_staff }} staff members
                                        </li>
                                    @endif
                                    @if($plan->max_services)
                                        <li class="text-sm text-gray-700">
                                            <i class="fas fa-check text-green-600 mr-2"></i>
                                            {{ $plan->max_services == 999999 ? 'Unlimited' : $plan->max_services }} services
                                        </li>
                                    @endif
                                    @if($plan->max_photos)
                                        <li class="text-sm text-gray-700">
                                            <i class="fas fa-check text-green-600 mr-2"></i>
                                            {{ $plan->max_photos == 999999 ? 'Unlimited' : $plan->max_photos }} gallery photos
                                        </li>
                                    @endif
                                    @if($plan->featured_listing)
                                        <li class="text-sm text-gray-700">
                                            <i class="fas fa-check text-green-600 mr-2"></i>Featured listing
                                        </li>
                                    @endif
                                    @if($plan->priority_placement)
                                        <li class="text-sm text-gray-700">
                                            <i class="fas fa-check text-green-600 mr-2"></i>Priority search placement
                                        </li>
                                    @endif
                                    @if($plan->analytics_access)
                                        <li class="text-sm text-gray-700">
                                            <i class="fas fa-check text-green-600 mr-2"></i>Analytics dashboard
                                        </li>
                                    @endif
                                </ul>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('admin.subscription-plans.edit', $plan) }}" 
                                   class="flex-1 px-4 py-2 bg-indigo-600 text-white text-center rounded hover:bg-indigo-700">
                                    Edit
                                </a>
                                <form action="{{ route('admin.subscription-plans.destroy', $plan) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure? This will fail if any active subscriptions use this plan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                        Delete
                                    </button>
                                </form>
                            </div>

                            <div class="mt-4 pt-4 border-t text-sm text-gray-500">
                                Active subscriptions: {{ $plan->subscriptions()->whereIn('status', ['active', 'trial'])->count() }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($plans->isEmpty())
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg mb-4">No subscription plans yet</p>
                    <a href="{{ route('admin.subscription-plans.create') }}" class="inline-block px-6 py-3 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Create Your First Plan
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
