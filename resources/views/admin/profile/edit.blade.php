<x-app-layout>
    <x-slot name="header">
        <div class="px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 hover:bg-yellow-300 rounded-lg transition-colors">
                    <i class="fas fa-bars text-gray-700"></i>
                </button>
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/KANIKI-logo.png') }}" alt="KANIKI Logo" class="h-12 w-12 object-contain">
                    <div>
                        <h1 class="text-3xl font-bold text-lime-600" style="font-family: Arial, sans-serif; letter-spacing: 2px;">KANIKI</h1>
                        <p class="text-xs text-lime-600 font-medium">ACTION PARTNERS</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">Super Administrator</p>
                </div>

                <!-- Profile Dropdown -->
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button @click="open = !open" class="flex items-center gap-2 p-2 hover:bg-yellow-300 rounded-lg transition-all">
                        <img src="{{ auth()->user()->profile_photo_url }}"
                             alt="{{ auth()->user()->name }}"
                             class="w-10 h-10 rounded-full object-cover border-2 border-yellow-300">
                        <i class="fas fa-chevron-down text-gray-700 text-xs"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 z-50"
                         style="display: none;">
                        <div class="py-1">
                            <a href="{{ route('admin.profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user mr-2"></i>Profile Settings
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <aside id="sidebar" class="translate-x-0 lg:translate-x-0 fixed lg:static inset-y-0 left-0 z-40 w-64 bg-white shadow-lg transition-transform duration-300 mt-14 lg:mt-0">
            <div class="p-6">
                <!-- Admin Info -->
                <div class="mb-8 p-4 bg-white rounded-lg border border-gray-200 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-600 rounded flex items-center justify-center">
                            <span class="text-white font-bold text-lg">A</span>
                        </div>
                        <div>
                            <p class="font-bold text-blue-900 text-sm">Admin Panel</p>
                            <p class="text-xs text-gray-600">KANIKI System</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-all">
                        <i class="fas fa-chart-line w-5"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.clients.index') }}" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-all">
                        <i class="fas fa-users w-5"></i>
                        <span>Manage Clients</span>
                    </a>

                    <a href="{{ route('admin.events.index') }}" class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-all">
                        <i class="fas fa-calendar w-5"></i>
                        <span>All Events</span>
                    </a>

                    <a href="{{ route('admin.profile.edit') }}" class="w-full flex items-center gap-3 px-4 py-3 bg-amber-200 text-gray-800 rounded-lg font-medium shadow-sm">
                        <i class="fas fa-user w-5"></i>
                        <span>Profile Settings</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <h2 class="text-4xl font-bold text-orange-500 mb-8">
                Profile Settings
            </h2>

            <div class="max-w-4xl space-y-6">
                <!-- Profile Information Card -->
                <div class="bg-white shadow-lg rounded-xl p-8 border border-gray-200">
                    <div class="max-w-3xl">
                        @include('admin.profile.partials.update-profile-information-form')
                    </div>
                </div>

                <!-- Password Update Card -->
                <div class="bg-white shadow-lg rounded-xl p-8 border border-gray-200">
                    <div class="max-w-3xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <!-- Delete Account Card -->
                <div class="bg-white shadow-lg rounded-xl p-8 border border-gray-200">
                    <div class="max-w-3xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        // Preview uploaded image
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profile-preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>
