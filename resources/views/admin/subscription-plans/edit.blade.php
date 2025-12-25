<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ isset($subscriptionPlan) ? 'Edit' : 'Create' }} Subscription Plan
            </h2>
            <a href="{{ route('admin.subscription-plans.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                <i class="fas fa-arrow-left mr-1"></i> Back to Plans
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ isset($subscriptionPlan) ? route('admin.subscription-plans.update', $subscriptionPlan) : route('admin.subscription-plans.store') }}" class="space-y-6">
                @csrf
                @if(isset($subscriptionPlan))
                    @method('PUT')
                @endif

                <!-- Basic Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">Basic Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Plan Name *</label>
                            <input type="text" name="name" value="{{ old('name', $subscriptionPlan->name ?? '') }}" required
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('name')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Slug *</label>
                            <input type="text" name="slug" value="{{ old('slug', $subscriptionPlan->slug ?? '') }}" required
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('slug')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" rows="3"
                                      class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $subscriptionPlan->description ?? '') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Entity Type *</label>
                            <select name="entity_type" required
                                    class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="clinic" {{ old('entity_type', $subscriptionPlan->entity_type ?? '') == 'clinic' ? 'selected' : '' }}>Clinic</option>
                                <option value="business" {{ old('entity_type', $subscriptionPlan->entity_type ?? '') == 'business' ? 'selected' : '' }}>Business</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Pricing -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">Pricing</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price *</label>
                            <input type="number" name="price" value="{{ old('price', $subscriptionPlan->price ?? 0) }}" step="0.01" min="0" required
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Annual Price</label>
                            <input type="number" name="annual_price" value="{{ old('annual_price', $subscriptionPlan->annual_price ?? '') }}" step="0.01" min="0"
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Currency *</label>
                            <input type="text" name="currency" value="{{ old('currency', $subscriptionPlan->currency ?? 'USD') }}" maxlength="3" required
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Billing Cycle (days) *</label>
                            <input type="number" name="billing_cycle_days" value="{{ old('billing_cycle_days', $subscriptionPlan->billing_cycle_days ?? 30) }}" min="1" required
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Trial Days</label>
                            <input type="number" name="trial_days" value="{{ old('trial_days', $subscriptionPlan->trial_days ?? '') }}" min="0"
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>

                <!-- Limits -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">Limits (leave blank for unlimited)</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Max Staff</label>
                            <input type="number" name="max_staff" value="{{ old('max_staff', $subscriptionPlan->max_staff ?? '') }}" min="0"
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="text-xs text-gray-500 mt-1">Leave blank for unlimited</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Max Services</label>
                            <input type="number" name="max_services" value="{{ old('max_services', $subscriptionPlan->max_services ?? '') }}" min="0"
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="text-xs text-gray-500 mt-1">Leave blank for unlimited</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Max Photos</label>
                            <input type="number" name="max_photos" value="{{ old('max_photos', $subscriptionPlan->max_photos ?? '') }}" min="0"
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="text-xs text-gray-500 mt-1">Leave blank for unlimited</p>
                        </div>
                    </div>
                </div>

                <!-- Features -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">Features</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="featured_listing" value="1" {{ old('featured_listing', $subscriptionPlan->featured_listing ?? false) ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Featured Listing</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="priority_placement" value="1" {{ old('priority_placement', $subscriptionPlan->priority_placement ?? false) ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Priority Search Placement</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="analytics_access" value="1" {{ old('analytics_access', $subscriptionPlan->analytics_access ?? false) ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Analytics Dashboard</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="social_media_links" value="1" {{ old('social_media_links', $subscriptionPlan->social_media_links ?? false) ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Social Media Links</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="contact_form" value="1" {{ old('contact_form', $subscriptionPlan->contact_form ?? false) ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Contact Form</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="appointment_booking" value="1" {{ old('appointment_booking', $subscriptionPlan->appointment_booking ?? false) ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Appointment Booking</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="verified_badge" value="1" {{ old('verified_badge', $subscriptionPlan->verified_badge ?? false) ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Verified Badge</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="custom_branding" value="1" {{ old('custom_branding', $subscriptionPlan->custom_branding ?? false) ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Custom Branding</span>
                        </label>
                    </div>
                </div>

                <!-- Settings -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">Settings</h3>
                    
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $subscriptionPlan->is_active ?? true) ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Active (available for selection)</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="is_popular" value="1" {{ old('is_popular', $subscriptionPlan->is_popular ?? false) ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Mark as "Most Popular"</span>
                        </label>
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('admin.subscription-plans.index') }}" 
                       class="px-6 py-3 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 font-medium">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-medium">
                        {{ isset($subscriptionPlan) ? 'Update Plan' : 'Create Plan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
