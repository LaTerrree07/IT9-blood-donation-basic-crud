<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 px-6 py-12">
        <div class="w-full max-w-md bg-white shadow-lg rounded-2xl p-8">
            <div class="mb-6 text-center">
                <h1 class="text-3xl font-bold text-[#0F213E]">Blood Donation Management System</h1>
                <p class="text-sm text-gray-500 mt-2">Sign in to continue</p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mt-4 flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#16325C] shadow-sm focus:ring-[#16325C]" name="remember">
                        <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-[#16325C] hover:underline" href="{{ route('password.request') }}">
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full bg-[#16325C] hover:bg-[#0F213E] text-white font-semibold py-2.5 rounded-lg transition">
                        Log in
                    </button>
                </div>

                @if (Route::has('register'))
                    <p class="text-sm text-center text-gray-600 mt-4">
                        No account yet?
                        <a href="{{ route('register') }}" class="text-[#16325C] font-medium hover:underline">
                            Register
                        </a>
                    </p>
                @endif
            </form>
        </div>
    </div>
</x-guest-layout>