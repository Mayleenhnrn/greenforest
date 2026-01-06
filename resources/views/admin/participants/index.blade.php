<x-app-layout>
    <x-slot name="header">
        <x-app-header role="superadmin" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-superadmin active="events" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-4xl font-bold text-orange-500 mb-2">
                        <i class="fas fa-users mr-3"></i>Event Participants
                    </h2>
                    <p class="text-gray-600">{{ $event->name }} by {{ $event->client->company_name }}</p>
                </div>
                <a href="{{ route('admin.events.show', $event) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg font-medium transition-all shadow-md hover:shadow-lg" style="color: #f3f4f6;">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Event
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200">
                <div class="text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sport Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gender</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered At</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($participants as $participant)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $participant->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $participant->department ?: '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            @if($participant->sport_category)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    {{ $participant->sport_category }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $participant->gender ?: '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            @php
                                                $statusColors = [
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'matched_activated' => 'bg-green-100 text-green-800',
                                                    'present' => 'bg-green-100 text-green-800',
                                                    'duplicate' => 'bg-orange-100 text-orange-800',
                                                    'rejected' => 'bg-red-100 text-red-800',
                                                ];
                                                $colorClass = $statusColors[$participant->status] ?? 'bg-gray-100 text-gray-800';
                                            @endphp
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $colorClass }}">
                                                {{ ucfirst(str_replace('_', ' ', $participant->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            @if($participant->registered_at)
                                                <div class="text-xs">
                                                    <div class="font-medium">{{ $participant->registered_at->format('M d, Y') }}</div>
                                                    <div class="text-gray-500">{{ $participant->registered_at->format('H:i:s') }}</div>
                                                </div>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            @if($participant->hasActiveTicket())
                                                <a href="{{ $participant->getTicketUrl() }}" target="_blank" class="text-green-600 hover:text-green-900">View Ticket</a>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-6 py-4 text-center text-sm text-gray-500">No participants found for this event.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $participants->links() }}
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
