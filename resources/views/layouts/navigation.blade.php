<nav x-data="{ open: false }" class="bg-slate-700 border-b border-slate-600">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-white" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <!-- Directory Dropdown -->
                    <div class="relative" @click.away="directoryOpen = false" x-data="{ directoryOpen: false }">
                        <button @click="directoryOpen = !directoryOpen" 
                                class="inline-flex items-center px-1 pt-6 pb-2 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none"
                                :class="directoryOpen || {{ request()->routeIs('directory.*', 'clinics.search', 'subscriptions.*', 'register-service.*') ? 'true' : 'false' }} ? 'border-cyan-400 text-white focus:border-cyan-300' : 'border-transparent text-slate-200 hover:text-white hover:border-slate-500 focus:text-white focus:border-slate-500'">
                            {{ __('Directory') }}
                            <svg class="fill-current h-4 w-4 ms-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <div x-show="directoryOpen" x-transition class="absolute left-0 mt-0 w-56 rounded-md shadow-lg bg-slate-700 ring-1 ring-slate-600 ring-opacity-50 z-50">
                            <a href="{{ route('directory.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white rounded-t-md @if(request()->routeIs('directory.*')) bg-indigo-600 text-white @endif">
                                {{ __('Members Directory') }}
                            </a>
                            <a href="{{ route('clinics.search') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white @if(request()->routeIs('clinics.search')) bg-indigo-600 text-white @endif">
                                {{ __('Healthcare Services') }}
                            </a>
                            @auth
                                <a href="{{ route('subscriptions.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white @if(request()->routeIs('subscriptions.*')) bg-indigo-600 text-white @endif">
                                    {{ __('Subscriptions') }}
                                </a>
                            @endauth
                            <a href="{{ route('register-service.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white rounded-b-md @if(request()->routeIs('register-service.*')) bg-indigo-600 text-white @endif">
                                {{ __('Register Service') }}
                            </a>
                        </div>
                    </div>

                    @can('view posts')
                        <div class="relative" @click.away="feedOpen = false" x-data="{ feedOpen: false }">
                            <button @click="feedOpen = !feedOpen" 
                                    class="inline-flex items-center px-1 pt-6 pb-2 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none"
                                    :class="feedOpen || {{ request()->routeIs('feed.*') || request()->routeIs('posts.index') ? 'true' : 'false' }} ? 'border-cyan-400 text-white focus:border-cyan-300' : 'border-transparent text-slate-200 hover:text-white hover:border-slate-500 focus:text-white focus:border-slate-500'">
                                {{ __('Feed') }}
                                <svg class="fill-current h-4 w-4 ms-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            
                            <div x-show="feedOpen" x-transition class="absolute left-0 mt-0 w-48 rounded-md shadow-lg bg-slate-700 ring-1 ring-slate-600 ring-opacity-50 z-50">
                                <a href="{{ route('feed.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white rounded-t-md @if(request()->routeIs('feed.*')) bg-indigo-600 text-white @endif">
                                    {{ __('All Posts') }}
                                </a>
                                <a href="{{ route('posts.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white rounded-b-md @if(request()->routeIs('posts.index')) bg-indigo-600 text-white @endif">
                                    {{ __('My Posts') }}
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('view connections')
                        <x-nav-link :href="route('network.index')" :active="request()->routeIs('network.*')">
                            {{ __('Network') }}
                        </x-nav-link>
                    @endcan

                    @auth
                        <div class="flex items-center" x-data="{ unreadMessages: 0 }" x-init="
                            const updateMessageCount = () => {
                                fetch('{{ route('messages.unread-count') }}')
                                    .then(res => res.json())
                                    .then(data => unreadMessages = data.count);
                            };
                            updateMessageCount();
                            setInterval(updateMessageCount, 30000);
                        ">
                            <x-nav-link :href="route('messages.index')" :active="request()->routeIs('messages.*')" class="flex items-center">
                                {{ __('Messages') }}
                                <span x-show="unreadMessages > 0" 
                                      x-text="unreadMessages" 
                                      class="ml-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full min-w-[1.25rem] h-5"></span>
                            </x-nav-link>
                        </div>

                        <div class="flex items-center" x-data="{ unreadLeads: 0 }" x-init="
                            const updateLeadCount = () => {
                                fetch('{{ route('leads.unread-count') }}')
                                    .then(res => res.json())
                                    .then(data => unreadLeads = data.count);
                            };
                            updateLeadCount();
                            setInterval(updateLeadCount, 30000);
                        ">
                            <x-nav-link :href="route('leads.index')" :active="request()->routeIs('leads.*')" class="flex items-center">
                                {{ __('Leads') }}
                                <span x-show="unreadLeads > 0" 
                                      x-text="unreadLeads" 
                                      class="ml-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full min-w-[1.25rem] h-5"></span>
                            </x-nav-link>
                        </div>
                    @endauth

                    <!-- Library Dropdown -->
                    <div class="relative" @click.away="libraryOpen = false" x-data="{ libraryOpen: false }">
                        <button @click="libraryOpen = !libraryOpen" 
                                class="inline-flex items-center px-1 pt-6 pb-2 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none"
                                :class="libraryOpen || {{ request()->routeIs('library.*', 'my-library.*') ? 'true' : 'false' }} ? 'border-cyan-400 text-white focus:border-cyan-300' : 'border-transparent text-slate-200 hover:text-white hover:border-slate-500 focus:text-white focus:border-slate-500'">
                            {{ __('Library') }}
                            <svg class="fill-current h-4 w-4 ms-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <div x-show="libraryOpen" x-transition class="absolute left-0 mt-0 w-48 rounded-md shadow-lg bg-slate-700 ring-1 ring-slate-600 ring-opacity-50 z-50">
                            <a href="{{ route('library.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white rounded-t-md @if(request()->routeIs('library.*') && !request()->routeIs('my-library.*')) bg-indigo-600 text-white @endif">
                                {{ __('Browse Library') }}
                            </a>
                            @auth
                                <a href="{{ route('my-library.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white @if(request()->routeIs('my-library.*')) bg-indigo-600 text-white @endif">
                                    {{ __('My Documents') }}
                                </a>
                                <a href="{{ route('my-library.create') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white rounded-b-md">
                                    {{ __('Upload Document') }}
                                </a>
                            @endauth
                        </div>
                    </div>

                    <x-nav-link :href="route('database.index')" :active="request()->routeIs('database.*')">
                        {{ __('Database') }}
                    </x-nav-link>

                    <x-nav-link :href="route('contact.index')" :active="request()->routeIs('contact.*')">
                        {{ __('Contact') }}
                    </x-nav-link>

                    @if(Auth::user() && Auth::user()->hasRole('admin'))
                        <div class="relative" @click.away="adminOpen = false" x-data="{ adminOpen: false }">
                            <button @click="adminOpen = !adminOpen" 
                                    class="inline-flex items-center px-1 pt-6 pb-2 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none"
                                    :class="adminOpen ? 'border-cyan-400 text-white focus:border-cyan-300' : 'border-transparent text-slate-200 hover:text-white hover:border-slate-500 focus:text-white focus:border-slate-500'">
                                {{ __('Admin') }}
                                <svg class="fill-current h-4 w-4 ms-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            
                            <div x-show="adminOpen" x-transition class="absolute left-0 mt-0 w-48 rounded-md shadow-lg bg-slate-700 ring-1 ring-slate-600 ring-opacity-50 z-50">
                                @can('view users')
                                    <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white rounded-t-md @if(request()->routeIs('admin.users.*')) bg-indigo-600 text-white @endif">
                                        {{ __('Users') }}
                                    </a>
                                @endcan
                                @can('view verifications')
                                    <a href="{{ route('admin.verifications.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white @if(request()->routeIs('admin.verifications.*')) bg-indigo-600 text-white @endif">
                                        {{ __('Verifications') }}
                                    </a>
                                @endcan
                                @can('view clinics')
                                    <a href="{{ route('admin.clinics.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white @if(request()->routeIs('admin.clinics.*')) bg-indigo-600 text-white @endif">
                                        {{ __('Healthcare Services') }}
                                    </a>
                                @endcan
                                @can('view specialties')
                                    <a href="{{ route('admin.specialties.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white @if(request()->routeIs('admin.specialties.*')) bg-indigo-600 text-white @endif">
                                        {{ __('Specialties') }}
                                    </a>
                                @endcan
                                <a href="{{ route('admin.services.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white @if(request()->routeIs('admin.services.*')) bg-indigo-600 text-white @endif">
                                    {{ __('Services') }}
                                </a>
                                <a href="{{ route('admin.countries.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white @if(request()->routeIs('admin.countries.*')) bg-indigo-600 text-white @endif">
                                    {{ __('Countries') }}
                                </a>
                                <a href="{{ route('admin.professional-roles.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white @if(request()->routeIs('admin.professional-roles.*')) bg-indigo-600 text-white @endif">
                                    {{ __('Professional Roles') }}
                                </a>
                                <a href="{{ route('admin.subscription-plans.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white @if(request()->routeIs('admin.subscription-plans.*')) bg-indigo-600 text-white @endif">
                                    {{ __('Subscription Plans') }}
                                </a>
                                <a href="{{ route('admin.documents.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white @if(request()->routeIs('admin.documents.*')) bg-indigo-600 text-white @endif">
                                    {{ __('Documents') }}
                                </a>
                                <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white @if(request()->routeIs('admin.categories.*')) bg-indigo-600 text-white @endif">
                                    {{ __('Categories') }}
                                </a>
                                <a href="{{ route('admin.broadcasts.index') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-600 hover:text-white rounded-b-md @if(request()->routeIs('admin.broadcasts.*')) bg-indigo-600 text-white @endif">
                                    {{ __('Email Broadcasts') }}
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            @auth
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <!-- Notification Bell -->
                    <div class="relative mr-4" x-data="{ unreadCount: 0 }" x-init="
                        const updateCount = () => {
                            fetch('{{ route('notifications.unread-count') }}')
                                .then(res => res.json())
                                .then(data => unreadCount = data.count);
                        };
                        updateCount();
                        setInterval(updateCount, 30000); // Poll every 30 seconds
                    ">
                        <a href="{{ route('notifications.index') }}" class="relative inline-block p-2 text-slate-300 hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <span x-show="unreadCount > 0" x-text="unreadCount" class="absolute -top-1 -right-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full min-w-[1.25rem] h-5"></span>
                        </a>
                    </div>

                    <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-slate-200 bg-slate-700 hover:text-white hover:bg-slate-600 focus:outline-none transition ease-in-out duration-150">
                            @php
                                $userProfile = null;
                                try {
                                    if (Auth::user() && method_exists(Auth::user(), 'profile') && Auth::user()->profile) {
                                        $userProfile = Auth::user()->profile;
                                    }
                                } catch (\Exception $e) {}
                            @endphp

                            @if ($userProfile && $userProfile->profile_picture_thumb)
                                <img src="{{ Storage::url($userProfile->profile_picture_thumb) }}" 
                                     alt="Profile" 
                                     class="w-8 h-8 rounded-full object-cover me-2 border border-gray-300">
                            @else
                                <svg class="w-8 h-8 rounded-full text-gray-400 me-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                            @endif

                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @php
                            $profileRoute = route('profile.edit');
                            try {
                                if (Auth::user() && (method_exists(Auth::user(), 'profile') && Auth::user()->profile || Auth::user()->hasRole('user'))) {
                                    $profileRoute = route('surgeon.profile.edit');
                                }
                            } catch (\Exception $e) {
                                // fallback to default profile route
                            }
                        @endphp

                        <x-dropdown-link :href="$profileRoute">
                            {{ __('Edit Profile') }}
                        </x-dropdown-link>

                        @if (Auth::user() && (method_exists(Auth::user(), 'profile') && Auth::user()->profile || Auth::user()->hasRole('user')))
                            <x-dropdown-link :href="route('surgeon.profile.show')">
                                {{ __('View Profile') }}
                            </x-dropdown-link>
                        @endif

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            @else
                <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-4">
                    <a href="{{ route('login') }}" class="text-sm text-slate-200 hover:text-white">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                            Register
                        </a>
                    @endif
                </div>
            @endauth

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-300 hover:text-white hover:bg-slate-700 focus:outline-none focus:bg-slate-700 focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-700 border-t border-slate-600">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('directory.index')" :active="request()->routeIs('directory.*')">
                {{ __('Directory') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('clinics.search')" :active="request()->routeIs('clinics.search')">
                {{ __('Find Healthcare Services') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('library.index')" :active="request()->routeIs('library.*')">
                {{ __('Library') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('database.index')" :active="request()->routeIs('database.*')">
                {{ __('Database') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('register-service.index')" :active="request()->routeIs('register-service.*')">
                {{ __('Register Service') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('contact.index')" :active="request()->routeIs('contact.*')">
                {{ __('Contact') }}
            </x-responsive-nav-link>

            @if(Auth::user() && Auth::user()->hasRole('user'))
                @can('view posts')
                    <div x-data="{ feedMenuOpen: false }" class="border-b border-slate-600">
                        <button @click="feedMenuOpen = !feedMenuOpen" class="w-full flex items-center justify-between px-4 py-2 text-base font-medium text-slate-200 hover:text-white hover:bg-slate-700 focus:outline-none focus:text-white focus:bg-slate-700 transition duration-150 ease-in-out">
                            <span>{{ __('Feed') }}</span>
                            <svg class="h-5 w-5 transition-transform" :class="feedMenuOpen ? 'rotate-180' : ''" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div x-show="feedMenuOpen" x-transition class="bg-slate-800">
                            <x-responsive-nav-link :href="route('feed.index')" :active="request()->routeIs('feed.*')" class="pl-8">
                                {{ __('All Posts') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('posts.index')" :active="request()->routeIs('posts.index')" class="pl-8">
                                {{ __('My Posts') }}
                            </x-responsive-nav-link>
                        </div>
                    </div>
                @endcan
                <x-responsive-nav-link :href="route('network.index')" :active="request()->routeIs('network.*')">
                    {{ __('Network') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('messages.index')" :active="request()->routeIs('messages.*')" 
                    x-data="{ unreadMessages: 0 }" x-init="
                        const updateMessageCount = () => {
                            fetch('{{ route('messages.unread-count') }}')
                                .then(res => res.json())
                                .then(data => unreadMessages = data.count);
                        };
                        updateMessageCount();
                        setInterval(updateMessageCount, 30000);
                    ">
                    <span>{{ __('Messages') }}</span>
                    <span x-show="unreadMessages > 0" x-text="'(' + unreadMessages + ')'" class="ml-1 text-red-600 font-semibold"></span>
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('leads.index')" :active="request()->routeIs('leads.*')" 
                    x-data="{ unreadLeads: 0 }" x-init="
                        const updateLeadCount = () => {
                            fetch('{{ route('leads.unread-count') }}')
                                .then(res => res.json())
                                .then(data => unreadLeads = data.count);
                        };
                        updateLeadCount();
                        setInterval(updateLeadCount, 30000);
                    ">
                    <span>{{ __('Leads') }}</span>
                    <span x-show="unreadLeads > 0" x-text="'(' + unreadLeads + ')'" class="ml-1 text-red-600 font-semibold"></span>
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')" 
                    x-data="{ unreadCount: 0 }" x-init="
                        const updateCount = () => {
                            fetch('{{ route('notifications.unread-count') }}')
                                .then(res => res.json())
                                .then(data => unreadCount = data.count);
                        };
                        updateCount();
                        setInterval(updateCount, 30000);
                    ">
                    <span>{{ __('Notifications') }}</span>
                    <span x-show="unreadCount > 0" x-text="'(' + unreadCount + ')'" class="ml-1 text-red-600 font-semibold"></span>
                </x-responsive-nav-link>
            @endif

            @if(Auth::user() && Auth::user()->hasRole('admin'))
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    {{ __('Admin: Users') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.verifications.index')" :active="request()->routeIs('admin.verifications.*')">
                    {{ __('Admin: Verifications') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.clinics.index')" :active="request()->routeIs('admin.clinics.*')">
                    {{ __('Admin: Healthcare Services') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.specialties.index')" :active="request()->routeIs('admin.specialties.*')">
                    {{ __('Admin: Specialties') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.professional-roles.index')" :active="request()->routeIs('admin.professional-roles.*')">
                    {{ __('Admin: Professional Roles') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.subscription-plans.index')" :active="request()->routeIs('admin.subscription-plans.*')">
                    {{ __('Admin: Subscription Plans') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        @auth
            <div class="pt-4 pb-1 border-t border-slate-600">
                <div class="px-4">
                    <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-300">{{ Auth::user()->email }}</div>
                </div>

            <div class="mt-3 space-y-1">
                @php
                    $responsiveProfile = route('profile.edit');
                    try {
                        if (Auth::user() && (method_exists(Auth::user(), 'profile') && Auth::user()->profile || Auth::user()->hasRole('surgeon'))) {
                            $responsiveProfile = route('surgeon.profile.edit');
                        }
                    } catch (\Exception $e) {
                        // ignore and keep default
                    }
                @endphp

                <x-responsive-nav-link :href="$responsiveProfile">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                @if (Auth::user() && (method_exists(Auth::user(), 'profile') && Auth::user()->profile || Auth::user()->hasRole('user')))
                    <x-responsive-nav-link :href="route('surgeon.profile.show')">
                        {{ __('View Profile') }}
                    </x-responsive-nav-link>
                @endif

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @else
            <!-- Guest Links for Mobile -->
            <div class="pt-4 pb-1 border-t border-slate-600">
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('login')">
                        {{ __('Log in') }}
                    </x-responsive-nav-link>
                    @if (Route::has('register'))
                        <x-responsive-nav-link :href="route('register')">
                            {{ __('Register') }}
                        </x-responsive-nav-link>
                    @endif
                </div>
            </div>
        @endauth
    </div>
</nav>
