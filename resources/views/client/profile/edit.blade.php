<x-app-layout>
    <x-slot name="header">
        <x-app-header role="client" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-client active="dashboard" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <h2 class="text-4xl font-bold text-orange-500 mb-8">
                Profile Settings
            </h2>

            <div class="max-w-4xl space-y-6">
                <!-- Profile Information Card -->
                <div class="bg-white shadow-lg rounded-xl p-8 border border-gray-200">
                    <div class="max-w-3xl">
                        @include('client.profile.partials.update-profile-information-form')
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
