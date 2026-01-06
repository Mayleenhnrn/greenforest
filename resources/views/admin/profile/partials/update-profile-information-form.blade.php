<section>
    <header>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">
            {{ __('Administrator Profile') }}
        </h2>

        <p class="text-gray-600 mb-6">
            {{ __("Update your administrator account information, photo, and contact details.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('admin.profile.update') }}" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Profile Photo Section -->
        <div class="flex items-start gap-6">
            <div class="flex-shrink-0">
                <div class="relative">
                    <img id="profile-preview" 
                         src="{{ $user->profile_photo_url }}" 
                         alt="Profile Photo" 
                         class="w-24 h-24 rounded-full object-cover border-4 border-yellow-200 shadow-lg">
                    <label for="profile_photo" class="absolute bottom-0 right-0 bg-yellow-500 hover:bg-yellow-600 text-white rounded-full p-2 cursor-pointer shadow-lg transition-colors">
                        <i class="fas fa-camera text-sm"></i>
                    </label>
                </div>
            </div>
            <div class="flex-1">
                <label for="profile_photo" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ __('Profile Photo') }}
                </label>
                <input id="profile_photo" 
                       name="profile_photo" 
                       type="file" 
                       accept="image/*"
                       onchange="previewImage(this)"
                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-yellow-50 file:text-yellow-700 hover:file:bg-yellow-100 transition-colors">
                <p class="mt-1 text-xs text-gray-500">JPG, PNG, GIF up to 2MB</p>
                <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />
            </div>
        </div>

        <!-- Personal Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <x-input-label for="name" :value="__('Full Name')" />
                <x-text-input id="name" 
                              name="name" 
                              type="text" 
                              class="mt-1 block w-full" 
                              :value="old('name', $user->name)" 
                              required 
                              autofocus 
                              autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email Address')" />
                <x-text-input id="email" 
                              name="email" 
                              type="email" 
                              class="mt-1 block w-full" 
                              :value="old('email', $user->email)" 
                              required 
                              autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2">
                        <p class="text-sm text-gray-800">
                            {{ __('Your email address is unverified.') }}

                            <button form="send-verification" class="underline text-sm text-yellow-600 hover:text-yellow-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                                {{ __('Click here to re-send the verification email.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 font-medium text-sm text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <x-input-label for="phone" :value="__('Phone Number')" />
                <x-text-input id="phone" 
                              name="phone" 
                              type="tel" 
                              class="mt-1 block w-full" 
                              :value="old('phone', $user->phone)" 
                              autocomplete="tel" />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>

            <div>
                <x-input-label for="company_name" :value="__('Organization/Department')" />
                <x-text-input id="company_name" 
                              name="company_name" 
                              type="text" 
                              class="mt-1 block w-full" 
                              :value="old('company_name', $user->company_name)" 
                              autocomplete="organization" 
                              placeholder="e.g., KANIKI Administration" />
                <x-input-error class="mt-2" :messages="$errors->get('company_name')" />
            </div>
        </div>

        <!-- Bio Section -->
        <div>
            <x-input-label for="bio" :value="__('Bio/Description')" />
            <textarea id="bio" 
                      name="bio" 
                      rows="4" 
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500"
                      placeholder="Tell us about your role and responsibilities...">{{ old('bio', $user->bio) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>

        <!-- Admin Badge -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-shield-alt text-blue-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">
                        Super Administrator Account
                    </h3>
                    <p class="text-sm text-blue-600">
                        You have full access to all system features and settings.
                    </p>
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-yellow-500 to-amber-500 border border-transparent rounded-lg font-semibold text-white uppercase tracking-widest hover:from-yellow-600 hover:to-amber-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition-all duration-150 shadow-lg hover:shadow-xl">
                <i class="fas fa-save mr-2"></i>
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 3000)"
                   class="text-sm text-green-600 font-medium">
                    <i class="fas fa-check-circle mr-1"></i>
                    {{ __('Profile updated successfully!') }}
                </p>
            @endif
        </div>
    </form>
</section>
