<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 px-6 py-12">
        <div class="w-full max-w-md bg-white shadow-lg rounded-2xl p-8">
            <div class="mb-6 text-center">
                <h1 class="text-3xl font-bold text-[#0F213E]">Blood Donation Management System</h1>
                <p class="text-sm text-gray-500 mt-2">Create your account</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full bg-[#16325C] hover:bg-[#0F213E] text-white font-semibold py-2.5 rounded-lg transition">
                        Register
                    </button>
                </div>

                <p class="text-sm text-center text-gray-600 mt-4">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-[#16325C] font-medium hover:underline">
                        Log in
                    </a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>