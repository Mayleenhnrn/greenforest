@props(['active' => ''])

<aside id="sidebar" class="-translate-x-full lg:translate-x-0 fixed lg:static inset-y-0 left-0 z-40 w-64 bg-white shadow-lg transition-transform duration-300 mt-14 lg:mt-0">
    <div class="p-6">

        <!-- Client Info -->
        <div class="mb-8 p-4 bg-white rounded-lg border border-gray-200 shadow-sm">
            <div class="flex items-center gap-3">
                <img src="{{ auth()->user()->profile_photo_url }}"
                     alt="{{ auth()->user()->name }}"
                     class="w-10 h-10 rounded-full object-cover border-2 border-blue-200">
                <div>
                    <p class="font-bold text-blue-900 text-sm">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-600">Managed by KANIKI</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="space-y-1">
            <a href="{{ route('dashboard') }}"
               class="w-full flex items-center gap-3 px-4 py-3 {{ $active === 'dashboard' ? 'bg-amber-200 text-gray-800 shadow-sm' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition-all">
                <i class="fas fa-chart-line w-5"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('client.events.index') }}"
               class="w-full flex items-center gap-3 px-4 py-3 {{ $active === 'events' ? 'bg-amber-200 text-gray-800 shadow-sm' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition-all">
                <i class="fas fa-calendar w-5"></i>
                <span>Event Management</span>
            </a>
        </nav>
    </div>
</aside>

