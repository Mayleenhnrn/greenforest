@props(['role' => 'superadmin'])

<div class="px-6 py-3 flex items-center justify-between">
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()" class="lg:hidden p-2 hover:bg-yellow-300 rounded-lg transition-colors">
            <i class="fas fa-bars text-gray-700"></i>
        </button>
        <div class="flex items-center gap-4">
            <img src="{{ asset('images/KANIKI.png') }}" alt="KANIKI Logo" class="h-16 w-auto object-contain">
            <img src="{{ asset('images/GFOREST.png') }}" alt="GForest Logo" class="h-16 w-auto object-contain">
            <img src="{{ asset('images/ADIDAS.png') }}" alt="Adidas Logo" class="h-10 w-auto object-contain">
            <img src="{{ asset('images/SEA_GAMES_THAILAND.png') }}" alt="SEA Games Thailand Logo" class="h-24 w-auto object-contain">
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button class="p-2 hover:bg-yellow-300 rounded-lg transition-all">
            <i class="fas fa-home text-gray-700"></i>
        </button>
        <button class="p-2 hover:bg-yellow-300 rounded-lg transition-all relative">
            <i class="fas fa-bell text-gray-700"></i>
        </button>
        <button class="p-2 hover:bg-yellow-300 rounded-lg transition-all">
            <i class="fas fa-envelope text-gray-700"></i>
        </button>
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2 p-2 hover:bg-yellow-300 rounded-lg transition-all">
                <img src="{{ auth()->user()->profile_photo_url }}" 
                     alt="{{ auth()->user()->name }}" 
                     class="w-8 h-8 rounded-full object-cover border-2 border-gray-300">
                <i class="fas fa-chevron-down text-gray-700 text-xs"></i>
            </button>
            
            <div x-show="open" 
                 @click.away="open = false"
                 x-transition
                 class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                @if($role === 'superadmin')
                    <a href="{{ route('admin.profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-user mr-2"></i> Profile
                    </a>
                @elseif($role === 'client')
                    <a href="{{ route('client.profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-user mr-2"></i> Profile
                    </a>
                @else
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-user mr-2"></i> Profile
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('-translate-x-full');
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const toggleButton = event.target.closest('button[onclick="toggleSidebar()"]');
        
        if (!sidebar.contains(event.target) && !toggleButton && window.innerWidth < 1024) {
            sidebar.classList.add('-translate-x-full');
        }
    });
</script>
@endpush

