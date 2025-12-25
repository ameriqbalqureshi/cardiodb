<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manage Subscription - {{ $clinic->name }}
            </h2>
            <a href="{{ route('admin.clinics.index') }}" class="text-sm text-gray-600">Back to Clinics</a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Current Subscription Status -->
        @if($clinic->activeSubscription)
            @php
                $currentSub = $clinic->activeSubscription;
                $currentPlan = $currentSub->plan;
            @endphp
            
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Current Subscription</h3>
                
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-sm text-gray-600">Plan</p>
                        <p class="font-semibold">{{ $currentPlan->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium
                            @if($currentSub->status === 'active') bg-green-100 text-green-800
                            @elseif($currentSub->status === 'trial') bg-blue-100 text-blue-800
                            @elseif($currentSub->status === 'cancelled') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($currentSub->status) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Started</p>
                        <p class="font-semibold">{{ $currentSub->starts_at?->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Price</p>
                        <p class="font-semibold">${{ number_format($currentPlan->price, 2) }}/month</p>
                    </div>
                </div>

                @if($currentSub->trial_ends_at)
                    <div class="mb-2">
                        <p class="text-sm text-gray-600">Trial Ends</p>
                        <p class="font-semibold">{{ $currentSub->trial_ends_at->format('M d, Y') }}</p>
                    </div>
                @endif

                @if($currentSub->next_billing_date)
                    <div class="mb-2">
                        <p class="text-sm text-gray-600">Next Billing</p>
                        <p class="font-semibold">{{ $currentSub->next_billing_date->format('M d, Y') }}</p>
                    </div>
                @endif

                @if($currentSub->notes)
                    <div class="mt-4 p-3 bg-gray-50 rounded">
                        <p class="text-sm text-gray-600">Notes</p>
                        <p class="text-sm">{{ $currentSub->notes }}</p>
                    </div>
                @endif

                <div class="flex gap-3 mt-4">
                    @if($currentSub->status === 'active' || $currentSub->status === 'trial')
                        <form method="POST" action="{{ route('admin.subscriptions.cancel', [$clinic, $currentSub]) }}"
                              onsubmit="return confirm('Cancel this subscription?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                Cancel Subscription
                            </button>
                        </form>
                    @elseif($currentSub->status === 'cancelled')
                        <form method="POST" action="{{ route('admin.subscriptions.reactivate', [$clinic, $currentSub]) }}">
                            @csrf
                            <button type="submit" class="text-sm px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Reactivate
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <p class="text-yellow-800">This clinic currently has no active subscription.</p>
            </div>
        @endif

        <!-- Assign/Change Subscription Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">
                {{ $clinic->activeSubscription ? 'Change' : 'Assign' }} Subscription Plan
            </h3>

            <form method="POST" action="{{ route('admin.subscriptions.update', $clinic) }}">
                @csrf
                @method('PUT')

                <!-- Select Plan -->
                <div class="mb-4">
                    <label for="plan_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Subscription Plan *
                    </label>
                    <select name="plan_id" id="plan_id" required
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- Select Plan --</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" 
                                    data-price="{{ $plan->price }}"
                                    data-billing="{{ $plan->billing_cycle_days }}">
                                {{ $plan->name }} - ${{ number_format($plan->price, 2) }}/month
                            </option>
                        @endforeach
                    </select>
                    @error('plan_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Status *
                    </label>
                    <select name="status" id="status" required
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="trial">Trial (30 days free)</option>
                        <option value="active" selected>Active (Paid)</option>
                        <option value="suspended">Suspended</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <!-- Trial End Date -->
                    <div>
                        <label for="trial_ends_at" class="block text-sm font-medium text-gray-700 mb-2">
                            Trial Ends At
                        </label>
                        <input type="date" name="trial_ends_at" id="trial_ends_at"
                               value="{{ old('trial_ends_at', now()->addDays(30)->format('Y-m-d')) }}"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Only for trial status</p>
                    </div>

                    <!-- Next Billing Date -->
                    <div>
                        <label for="next_billing_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Next Billing Date
                        </label>
                        <input type="date" name="next_billing_date" id="next_billing_date"
                               value="{{ old('next_billing_date', now()->addDays(30)->format('Y-m-d')) }}"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <!-- Amount Paid -->
                    <div>
                        <label for="amount_paid" class="block text-sm font-medium text-gray-700 mb-2">
                            Amount Paid ($)
                        </label>
                        <input type="number" step="0.01" name="amount_paid" id="amount_paid"
                               value="{{ old('amount_paid') }}"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                               placeholder="0.00">
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">
                            Payment Method
                        </label>
                        <select name="payment_method" id="payment_method"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">-- None --</option>
                            <option value="credit_card">Credit Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="paypal">PayPal</option>
                            <option value="stripe">Stripe</option>
                            <option value="cash">Cash</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>

                <!-- Transaction ID -->
                <div class="mb-4">
                    <label for="transaction_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Transaction ID
                    </label>
                    <input type="text" name="transaction_id" id="transaction_id"
                           value="{{ old('transaction_id') }}"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           placeholder="e.g., TXN-123456">
                </div>

                <!-- Auto Renew -->
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="auto_renew" value="1" checked
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Auto-renew subscription</span>
                    </label>
                </div>

                <!-- Notes -->
                <div class="mb-6">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Notes (Optional)
                    </label>
                    <textarea name="notes" id="notes" rows="3"
                              class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                              placeholder="Any additional notes about this subscription...">{{ old('notes') }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        {{ $clinic->activeSubscription ? 'Change' : 'Assign' }} Subscription
                    </button>
                    <a href="{{ route('admin.clinics.index') }}" 
                       class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Subscription History -->
        @if($clinic->subscriptions->count() > 0)
            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h3 class="text-lg font-semibold mb-4">Subscription History</h3>
                
                <div class="space-y-3">
                    @foreach($clinic->subscriptions()->latest()->get() as $sub)
                        <div class="border-l-4 pl-4 py-2
                            @if($sub->status === 'active') border-green-500
                            @elseif($sub->status === 'trial') border-blue-500
                            @elseif($sub->status === 'cancelled') border-red-500
                            @else border-gray-500
                            @endif">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-semibold">{{ $sub->plan->name }}</p>
                                    <p class="text-sm text-gray-600">
                                        {{ $sub->starts_at?->format('M d, Y') }} - 
                                        {{ $sub->ends_at?->format('M d, Y') ?? 'Ongoing' }}
                                    </p>
                                    @if($sub->amount_paid)
                                        <p class="text-sm text-gray-600">Paid: ${{ number_format($sub->amount_paid, 2) }}</p>
                                    @endif
                                </div>
                                <span class="text-xs px-2 py-1 rounded
                                    @if($sub->status === 'active') bg-green-100 text-green-800
                                    @elseif($sub->status === 'trial') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($sub->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
