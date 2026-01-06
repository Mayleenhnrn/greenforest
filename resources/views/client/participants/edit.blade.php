<x-app-layout>
    <x-slot name="header">
        <x-app-header role="client" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-client active="events" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <div class="max-w-4xl mx-auto">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 text-text-dark">
                    <h3 class="text-xl font-semibold mb-6">Edit Participant Information</h3>
                    
                    <form action="{{ route('client.events.participants.update', [$event, $participant]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($event->registration_fields as $field)
                                @php
                                    if (is_array($field)) {
                                        $fieldName = $field['name'];
                                        $fieldType = $field['type'];
                                    } else {
                                        $fieldName = $field;
                                        $fieldType = 'text';
                                    }
                                    // Only name is required for manual entry, email is optional
                                    $isRequired = in_array($fieldName, ['name']);
                                    
                                    // Get current value from participant data
                                    $currentValue = '';
                                    if ($participant->is_from_roster && !empty($participant->roster_data)) {
                                        $currentValue = $participant->roster_data[$fieldName] ?? '';
                                    } elseif (!empty($participant->registration_data)) {
                                        $currentValue = $participant->registration_data[$fieldName] ?? '';
                                    }
                                    
                                    // For core fields, get from participant model directly
                                    if ($fieldName === 'name') {
                                        $currentValue = $participant->name;
                                    } elseif ($fieldName === 'email') {
                                        $currentValue = $participant->email;
                                    } elseif ($fieldName === 'phone') {
                                        $currentValue = $participant->phone;
                                    }
                                @endphp
                                
                                <div>
                                    <x-input-label :for="$fieldName" :value="ucfirst(str_replace('_', ' ', $fieldName))" />
                                    
                                    @if($fieldType === 'textarea')
                                        <textarea 
                                            id="{{ $fieldName }}" 
                                            name="{{ $fieldName }}" 
                                            class="block mt-1 w-full border-gray-300 focus:border-primary-dark focus:ring-primary-dark rounded-md shadow-sm"
                                            rows="3"
                                            {{ $isRequired ? 'required' : '' }}>{{ old($fieldName, $currentValue) }}</textarea>
                                    @elseif($fieldType === 'select')
                                        <select 
                                            id="{{ $fieldName }}" 
                                            name="{{ $fieldName }}" 
                                            class="block mt-1 w-full border-gray-300 focus:border-primary-dark focus:ring-primary-dark rounded-md shadow-sm"
                                            {{ $isRequired ? 'required' : '' }}>
                                            <option value="">Select {{ ucfirst(str_replace('_', ' ', $fieldName)) }}</option>
                                            @if(isset($field['options']))
                                                @foreach($field['options'] as $option)
                                                    <option value="{{ $option }}" {{ old($fieldName, $currentValue) === $option ? 'selected' : '' }}>
                                                        {{ $option }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    @else
                                        <x-text-input 
                                            :id="$fieldName" 
                                            class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" 
                                            :type="$fieldType" 
                                            :name="$fieldName" 
                                            :value="old($fieldName, $currentValue)" 
                                            :required="$isRequired" />
                                    @endif
                                    
                                    <x-input-error :messages="$errors->get($fieldName)" class="mt-2" />
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-8 border-t pt-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <x-input-label for="status" :value="__('Status')" />
                                    <select id="status" name="status" class="block mt-1 w-full border-gray-300 focus:border-primary-dark focus:ring-primary-dark rounded-md shadow-sm">
                                        <option value="pending" {{ old('status', $participant->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="matched_activated" {{ old('status', $participant->status) === 'matched_activated' ? 'selected' : '' }}>Activated</option>
                                        <option value="duplicate" {{ old('status', $participant->status) === 'duplicate' ? 'selected' : '' }}>Duplicate</option>
                                        <option value="rejected" {{ old('status', $participant->status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="is_from_roster" :value="__('Source')" />
                                    <select id="is_from_roster" name="is_from_roster" class="block mt-1 w-full border-gray-300 focus:border-primary-dark focus:ring-primary-dark rounded-md shadow-sm">
                                        <option value="1" {{ old('is_from_roster', $participant->is_from_roster) ? 'selected' : '' }}>Roster</option>
                                        <option value="0" {{ !old('is_from_roster', $participant->is_from_roster) ? 'selected' : '' }}>Registration</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('is_from_roster')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-8">
                            <button type="button" 
                                    onclick="if(confirm('Are you sure you want to delete this participant?')) { document.getElementById('delete-form').submit(); }" 
                                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-colors">
                                Delete Participant
                            </button>
                            
                            <div class="flex space-x-4">
                                <a href="{{ route('client.events.participants.index', $event) }}" 
                                   class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-colors">
                                    Cancel
                                </a>
                                <button type="submit" 
                                        class="bg-primary hover:bg-primary-dark text-text-dark font-bold py-2 px-4 rounded-lg shadow-md transition-colors">
                                    Update Participant
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Delete Form -->
                    <form id="delete-form" action="{{ route('client.events.participants.destroy', [$event, $participant]) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
