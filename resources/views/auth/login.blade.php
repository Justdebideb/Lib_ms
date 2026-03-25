<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-bright mb-2">
                Email Address
            </label>
            <input
                id="email"
                class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 outline-none transition-all duration-300"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email address"
                required
                autofocus
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-bright mb-2">
                Password
            </label>
            <div class="relative">
                <input
                    id="password"
                    class="input-glass w-full px-4 py-3 pr-12 rounded-lg text-white placeholder-gray-400 outline-none transition-all duration-300"
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                />
                <button
                    type="button"
                    onclick="togglePassword('password')"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-muted hover:text-bright transition-colors"
                >
                    <i class="fas fa-eye" id="password-toggle"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="flex items-center cursor-pointer">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="w-4 h-4 rounded bg-gray-700 border-subtle text-blue-500 focus:ring-blue-500 focus:ring-offset-0"
                    name="remember"
                >
                <span class="ml-2 text-sm text-muted">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a
                    class="text-sm text-blue-400 hover:text-blue-300 transition-colors duration-200"
                    href="{{ route('password.request') }}"
                >
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button
                type="submit"
                class="btn-gradient w-full py-3 px-4 rounded-lg text-white font-medium shadow-lg transform transition-all duration-300 hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-gray-900"
            >
                Sign In
            </button>
        </div>
    </form>

    <script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const toggle = document.getElementById(inputId + '-toggle');

        if (input.type === 'password') {
            input.type = 'text';
            toggle.classList.remove('fa-eye');
            toggle.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            toggle.classList.remove('fa-eye-slash');
            toggle.classList.add('fa-eye');
        }
    }
    </script>
</x-guest-layout>
