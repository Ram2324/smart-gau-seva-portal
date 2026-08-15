<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Role Selection -->
        <div class="mt-4">
            <x-input-label for="role" :value="__('I am a:')" />
            <select id="role" name="role" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required onchange="toggleRoleFields()">
                <option value="citizen" {{ old('role') === 'citizen' ? 'selected' : '' }}>Citizen</option>
                <option value="gaushala" {{ old('role') === 'gaushala' ? 'selected' : '' }}>Gaushala Owner</option>
                <option value="vet" {{ old('role') === 'vet' ? 'selected' : '' }}>Veterinarian</option>
                <option value="volunteer" {{ old('role') === 'volunteer' ? 'selected' : '' }}>Volunteer</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        {{-- Gaushala Fields --}}
        <div id="gaushala-fields" class="hidden mt-4 space-y-4 border-t pt-4">
            <p class="text-sm text-gray-500">Gaushala Details (verification ke liye zaroori)</p>

            <div>
                <x-input-label for="gaushala_name" value="Gaushala Name" />
                <x-text-input id="gaushala_name" class="block mt-1 w-full" type="text" name="gaushala_name" :value="old('gaushala_name')" />
                <x-input-error :messages="$errors->get('gaushala_name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="registration_no" value="Registration Number" />
                <x-text-input id="registration_no" class="block mt-1 w-full" type="text" name="registration_no" :value="old('registration_no')" />
                <x-input-error :messages="$errors->get('registration_no')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="address" value="Address" />
                <x-text-input id="address" class="block mt-1 w-full" type="text" name="address" :value="old('address')" />
                <x-input-error :messages="$errors->get('address')" class="mt-2" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="city" value="City" />
                    <x-text-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city')" />
                </div>
                <div>
                    <x-input-label for="capacity" value="Capacity" />
                    <x-text-input id="capacity" class="block mt-1 w-full" type="number" name="capacity" :value="old('capacity')" />
                </div>
            </div>

            <div>
                <x-input-label for="contact_number" value="Contact Number" />
                <x-text-input id="contact_number" class="block mt-1 w-full" type="text" name="contact_number" :value="old('contact_number')" />
                <x-input-error :messages="$errors->get('contact_number')" class="mt-2" />
            </div>
        </div>

        {{-- Vet Fields --}}
        <div id="vet-fields" class="hidden mt-4 space-y-4 border-t pt-4">
            <p class="text-sm text-gray-500">Veterinarian Details (verification ke liye zaroori)</p>

            <div>
                <x-input-label for="qualification" value="Qualification" />
                <x-text-input id="qualification" class="block mt-1 w-full" type="text" name="qualification" :value="old('qualification')" />
                <x-input-error :messages="$errors->get('qualification')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="license_no" value="License Number" />
                <x-text-input id="license_no" class="block mt-1 w-full" type="text" name="license_no" :value="old('license_no')" />
                <x-input-error :messages="$errors->get('license_no')" class="mt-2" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="specialization" value="Specialization" />
                    <x-text-input id="specialization" class="block mt-1 w-full" type="text" name="specialization" :value="old('specialization')" />
                </div>
                <div>
                    <x-input-label for="experience_years" value="Experience (years)" />
                    <x-text-input id="experience_years" class="block mt-1 w-full" type="number" name="experience_years" :value="old('experience_years')" />
                </div>
            </div>
        </div>

        {{-- Volunteer Fields --}}
        <div id="volunteer-fields" class="hidden mt-4 space-y-4 border-t pt-4">
            <p class="text-sm text-gray-500">Volunteer Details</p>

            <div>
                <x-input-label for="area_covered" value="Area Covered" />
                <x-text-input id="area_covered" class="block mt-1 w-full" type="text" name="area_covered" :value="old('area_covered')" />
                <x-input-error :messages="$errors->get('area_covered')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="skills" value="Skills (optional)" />
                <x-text-input id="skills" class="block mt-1 w-full" type="text" name="skills" :value="old('skills')" />
            </div>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        function toggleRoleFields() {
            const role = document.getElementById('role').value;
            document.getElementById('gaushala-fields').classList.add('hidden');
            document.getElementById('vet-fields').classList.add('hidden');
            document.getElementById('volunteer-fields').classList.add('hidden');

            if (role === 'gaushala') {
                document.getElementById('gaushala-fields').classList.remove('hidden');
            } else if (role === 'vet') {
                document.getElementById('vet-fields').classList.remove('hidden');
            } else if (role === 'volunteer') {
                document.getElementById('volunteer-fields').classList.remove('hidden');
            }
        }

        // Page load hote hi bhi check karo (agar validation error ke baad wapas aaye ho)
        document.addEventListener('DOMContentLoaded', toggleRoleFields);
    </script>
</x-guest-layout>