<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Header -->
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full mb-6 shadow-lg">
                    <i class="fas fa-user-cog text-2xl text-white"></i>
                </div>
                <h1 class="text-4xl font-bold text-gray-900 mb-4">
                    Profile <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Settings</span>
                </h1>
                <p class="text-xl text-gray-600">
                    Manage your account information and preferences
                </p>
            </div>

            <div class="space-y-8">
                <!-- Profile Information -->
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-8 py-6">
                        <h2 class="text-2xl font-bold text-white flex items-center">
                            <i class="fas fa-user mr-3"></i>
                            Profile Information
                        </h2>
                        <p class="text-blue-100 mt-2">Update your account's profile information and email address.</p>
                    </div>
                    
                    <div class="p-8">
                        <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                            @csrf
                            @method('patch')

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Name -->
                                <div>
                                    <x-input-label for="name" :value="__('Full Name')" class="text-gray-700 font-semibold mb-2" />
                                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                                </div>

                                <!-- Email -->
                                <div>
                                    <x-input-label for="email" :value="__('Email Address')" class="text-gray-700 font-semibold mb-2" />
                                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200" :value="old('email', $user->email)" required autocomplete="username" />
                                    <x-input-error class="mt-2" :messages="$errors->get('email')" />

                                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                        <div class="mt-2">
                                            <p class="text-sm text-gray-800">
                                                {{ __('Your email address is unverified.') }}

                                                <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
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

                            <!-- Bio -->
                            <div>
                                <x-input-label for="bio" :value="__('Bio')" class="text-gray-700 font-semibold mb-2" />
                                <textarea id="bio" name="bio" rows="4" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200" placeholder="Tell us about yourself...">{{ old('bio', $user->bio) }}</textarea>
                                <p class="mt-1 text-sm text-gray-500">Brief description for your profile. This will be visible to other users.</p>
                                <x-input-error class="mt-2" :messages="$errors->get('bio')" />
                            </div>

                            <!-- Social Links -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="website" :value="__('Website')" class="text-gray-700 font-semibold mb-2" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-globe text-gray-400"></i>
                                        </div>
                                        <x-text-input id="website" name="website" type="url" class="mt-1 block w-full pl-10 rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200" :value="old('website', $user->website)" placeholder="https://yourwebsite.com" />
                                    </div>
                                    <x-input-error class="mt-2" :messages="$errors->get('website')" />
                                </div>

                                <div>
                                    <x-input-label for="github" :value="__('GitHub')" class="text-gray-700 font-semibold mb-2" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fab fa-github text-gray-400"></i>
                                        </div>
                                        <x-text-input id="github" name="github" type="url" class="mt-1 block w-full pl-10 rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200" :value="old('github', $user->github)" placeholder="https://github.com/username" />
                                    </div>
                                    <x-input-error class="mt-2" :messages="$errors->get('github')" />
                                </div>

                                <div>
                                    <x-input-label for="linkedin" :value="__('LinkedIn')" class="text-gray-700 font-semibold mb-2" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fab fa-linkedin text-gray-400"></i>
                                        </div>
                                        <x-text-input id="linkedin" name="linkedin" type="url" class="mt-1 block w-full pl-10 rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200" :value="old('linkedin', $user->linkedin)" placeholder="https://linkedin.com/in/username" />
                                    </div>
                                    <x-input-error class="mt-2" :messages="$errors->get('linkedin')" />
                                </div>

                                <div>
                                    <x-input-label for="twitter" :value="__('Twitter')" class="text-gray-700 font-semibold mb-2" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fab fa-twitter text-gray-400"></i>
                                        </div>
                                        <x-text-input id="twitter" name="twitter" type="url" class="mt-1 block w-full pl-10 rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200" :value="old('twitter', $user->twitter)" placeholder="https://twitter.com/username" />
                                    </div>
                                    <x-input-error class="mt-2" :messages="$errors->get('twitter')" />
                                </div>
                            </div>

                            <div class="flex items-center justify-end pt-6">
                                @if (session('status') === 'profile-updated')
                                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600 mr-4 flex items-center">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        {{ __('Saved successfully!') }}
                                    </p>
                                @endif

                                <x-primary-button class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 px-8 py-3 rounded-xl font-semibold transition-all duration-200 transform hover:scale-105">
                                    <i class="fas fa-save mr-2"></i>
                                    {{ __('Save Changes') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Update Password -->
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 overflow-hidden">
                    <div class="bg-gradient-to-r from-orange-500 to-red-500 px-8 py-6">
                        <h2 class="text-2xl font-bold text-white flex items-center">
                            <i class="fas fa-lock mr-3"></i>
                            Update Password
                        </h2>
                        <p class="text-orange-100 mt-2">Ensure your account is using a long, random password to stay secure.</p>
                    </div>
                    
                    <div class="p-8">
                        <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                            @csrf
                            @method('put')

                            <div>
                                <x-input-label for="update_password_current_password" :value="__('Current Password')" class="text-gray-700 font-semibold mb-2" />
                                <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 transition-all duration-200" autocomplete="current-password" />
                                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="update_password_password" :value="__('New Password')" class="text-gray-700 font-semibold mb-2" />
                                    <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 transition-all duration-200" autocomplete="new-password" />
                                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" class="text-gray-700 font-semibold mb-2" />
                                    <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 transition-all duration-200" autocomplete="new-password" />
                                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                                </div>
                            </div>

                            <div class="flex items-center justify-end pt-6">
                                @if (session('status') === 'password-updated')
                                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600 mr-4 flex items-center">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        {{ __('Password updated successfully!') }}
                                    </p>
                                @endif

                                <x-primary-button class="bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 px-8 py-3 rounded-xl font-semibold transition-all duration-200 transform hover:scale-105">
                                    <i class="fas fa-key mr-2"></i>
                                    {{ __('Update Password') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Delete Account -->
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl shadow-xl border border-red-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-red-500 to-pink-500 px-8 py-6">
                        <h2 class="text-2xl font-bold text-white flex items-center">
                            <i class="fas fa-exclamation-triangle mr-3"></i>
                            Delete Account
                        </h2>
                        <p class="text-red-100 mt-2">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
                    </div>
                    
                    <div class="p-8">
                        <p class="text-gray-600 mb-6">
                            Before deleting your account, please download any data or information that you wish to retain. This action cannot be undone.
                        </p>

                        <x-danger-button
                            x-data=""
                            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                            class="bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 px-8 py-3 rounded-xl font-semibold transition-all duration-200 transform hover:scale-105"
                        >
                            <i class="fas fa-trash mr-2"></i>
                            {{ __('Delete Account') }}
                        </x-danger-button>

                        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                            <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                                @csrf
                                @method('delete')

                                <h2 class="text-lg font-medium text-gray-900">
                                    {{ __('Are you sure you want to delete your account?') }}
                                </h2>

                                <p class="mt-1 text-sm text-gray-600">
                                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                                </p>

                                <div class="mt-6">
                                    <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                                    <x-text-input
                                        id="password"
                                        name="password"
                                        type="password"
                                        class="mt-1 block w-3/4 rounded-xl"
                                        placeholder="{{ __('Password') }}"
                                    />

                                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                                </div>

                                <div class="mt-6 flex justify-end">
                                    <x-secondary-button x-on:click="$dispatch('close')" class="rounded-xl">
                                        {{ __('Cancel') }}
                                    </x-secondary-button>

                                    <x-danger-button class="ms-3 bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 rounded-xl">
                                        {{ __('Delete Account') }}
                                    </x-danger-button>
                                </div>
                            </form>
                        </x-modal>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>
</x-app-layout>
