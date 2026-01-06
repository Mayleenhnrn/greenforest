<nav x-data="{ open: false }" class="bg-gradient-to-r from-primary to-secondary border-b border-accent shadow-lg">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                        <img src="{{ asset('images/ALL_LOGO.png') }}" alt="Event Logo" class="h-10 w-auto">
                        <span class="text-xl font-bold text-text-dark">KANIKI Events</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    @if(auth()->user()->isSuperadmin())
                        <x-nav-link :href="route('admin.clients.index')" :active="request()->routeIs('admin.clients.*')">
                            {{ __('Clients') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.events.index')" :active="request()->routeIs('admin.events.*')">
                            {{ __('Events') }}
                        </x-nav-link>
                        <x-nav-link :href="route('scanner.index')" :active="request()->routeIs('scanner.*')">
                            {{ __('QR Scanner') }}
                        </x-nav-link>
                    @endif
                    @if(auth()->user()->isClient())
                        <x-nav-link :href="route('client.events.index')" :active="request()->routeIs('client.events.*')">
                            {{ __('My Events') }}
                        </x-nav-link>
                        <x-nav-link :href="route('client.events.create')" :active="request()->routeIs('client.events.create')">
                            {{ __('+ New Event') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-text-dark bg-card hover:bg-primary-light focus:outline-none transition ease-in-out duration-150 shadow-sm">
                            <!-- Profile Photo -->
                            <img src="{{ Auth::user()->profile_photo_url }}"
                                 alt="{{ Auth::user()->name }}"
                                 class="w-10 h-10 rounded-full object-cover border-2 border-yellow-300 mr-3">

                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if(auth()->user()->isSuperadmin())
                            <x-dropdown-link :href="route('admin.profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>
                        @elseif(auth()->user()->isClient())
                            <x-dropdown-link :href="route('client.profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>
                        @else
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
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

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-text-dark hover:text-accent hover:bg-primary-light focus:outline-none focus:bg-primary-light focus:text-accent transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            @if(auth()->user()->isSuperadmin())
                <x-responsive-nav-link :href="route('admin.clients.index')" :active="request()->routeIs('admin.clients.*')">
                    {{ __('Clients') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.events.index')" :active="request()->routeIs('admin.events.*')">
                    {{ __('Events') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('scanner.index')" :active="request()->routeIs('scanner.*')">
                    {{ __('QR Scanner') }}
                </x-responsive-nav-link>
            @endif
            @if(auth()->user()->isClient())
                <x-responsive-nav-link :href="route('client.events.index')" :active="request()->routeIs('client.events.*')">
                    {{ __('My Events') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.events.create')" :active="request()->routeIs('client.events.create')">
                    {{ __('+ New Event') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-accent bg-primary-light">
            <div class="px-4 flex items-center gap-3">
                <!-- Profile Photo -->
                <img src="{{ Auth::user()->profile_photo_url }}"
                     alt="{{ Auth::user()->name }}"
                     class="w-10 h-10 rounded-full object-cover border-2 border-yellow-300">

                <div>
                    <div class="font-medium text-base text-text-dark">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-text-light">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                @if(auth()->user()->isSuperadmin())
                    <x-responsive-nav-link :href="route('admin.profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>
                @elseif(auth()->user()->isClient())
                    <x-responsive-nav-link :href="route('client.profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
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
    </div>
</nav>
