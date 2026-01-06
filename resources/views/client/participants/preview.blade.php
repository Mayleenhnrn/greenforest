<x-app-layout>
    <x-slot name="header">
        <x-app-header role="client" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-client active="events" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <div class="max-w-7xl mx-auto">
            
            @if(!empty($previewData['errors']))
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <h4 class="text-red-800 font-semibold mb-2">Errors found in uploaded file:</h4>
                    <ul class="text-red-700 text-sm list-disc list-inside">
                        @foreach($previewData['errors'] as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 text-text-dark">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-semibold">Review Participant Data</h3>
                        <div class="text-sm text-gray-600">
                            Total rows: {{ count($previewData['data']) }}
                        </div>
                    </div>

                    <form action="{{ route('client.events.participants.generate', $event) }}" method="POST">
                        @csrf
                        
                        <div class="mb-4 flex justify-between items-center">
                            <div>
                                <button type="button" id="select-all" class="text-sm bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg">
                                    Select All
                                </button>
                                <button type="button" id="select-none" class="text-sm bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg ml-2">
                                    Select None
                                </button>
                            </div>
                            <button type="submit" class="text-sm bg-primary hover:bg-primary-dark text-text-dark font-bold py-2 px-4 rounded-lg shadow-md transition-colors">
                                Generate Selected Participants
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-text-light uppercase tracking-wider">
                                            <input type="checkbox" id="select-all-checkbox" class="rounded">
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-text-light uppercase tracking-wider">Row</th>
                                        @foreach($previewData['headers'] as $header)
                                            <th class="px-6 py-3 text-left text-xs font-medium text-text-light uppercase tracking-wider">
                                                {{ ucfirst(str_replace('_', ' ', $header)) }}
                                            </th>
                                        @endforeach
                                        <th class="px-6 py-3 text-left text-xs font-medium text-text-light uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($previewData['data'] as $row)
                                        <tr class="hover:bg-gray-50 {{ $row['status'] === 'exists' ? 'bg-yellow-50' : '' }}">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($row['status'] === 'new')
                                                    <input type="checkbox" name="selected_rows[]" value="{{ $row['row'] }}" class="rounded row-checkbox" checked>
                                                @else
                                                    <input type="checkbox" disabled class="rounded opacity-50">
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-text-dark">
                                                {{ $row['row'] }}
                                            </td>
                                            @foreach($previewData['headers'] as $header)
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-text-light">
                                                    {{ $row['data'][$header] ?? '' }}
                                                </td>
                                            @endforeach
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                @if($row['status'] === 'exists')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                        Already exists
                                                    </span>
                                                @else
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        New
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="bg-primary hover:bg-primary-dark text-text-dark font-bold py-3 px-6 rounded-lg shadow-md transition-colors">
                                Generate Selected Participants ({{ count(array_filter($previewData['data'], fn($row) => $row['status'] === 'new')) }} new)
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAllBtn = document.getElementById('select-all');
            const selectNoneBtn = document.getElementById('select-none');
            const selectAllCheckbox = document.getElementById('select-all-checkbox');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');

            selectAllBtn.addEventListener('click', function() {
                rowCheckboxes.forEach(checkbox => {
                    if (!checkbox.disabled) {
                        checkbox.checked = true;
                    }
                });
                updateSelectAllCheckbox();
            });

            selectNoneBtn.addEventListener('click', function() {
                rowCheckboxes.forEach(checkbox => {
                    if (!checkbox.disabled) {
                        checkbox.checked = false;
                    }
                });
                updateSelectAllCheckbox();
            });

            selectAllCheckbox.addEventListener('change', function() {
                rowCheckboxes.forEach(checkbox => {
                    if (!checkbox.disabled) {
                        checkbox.checked = this.checked;
                    }
                });
            });

            rowCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelectAllCheckbox);
            });

            function updateSelectAllCheckbox() {
                const enabledCheckboxes = Array.from(rowCheckboxes).filter(cb => !cb.disabled);
                const checkedCount = enabledCheckboxes.filter(cb => cb.checked).length;
                
                selectAllCheckbox.checked = checkedCount === enabledCheckboxes.length;
                selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < enabledCheckboxes.length;
            }

            updateSelectAllCheckbox();
        });
    </script>
            </div>
        </main>
    </div>
</x-app-layout>
