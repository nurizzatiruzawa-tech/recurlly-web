<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center">
        <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Sign In to Recurlly</h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1">Manage your recurring subscriptions & budget</p>
    </div>

    <!-- Quick Demo Box -->
    <div class="mb-5 p-3.5 rounded-2xl bg-pink-50 dark:bg-[#1D172E] border border-pink-200 dark:border-pink-500/30 flex items-center justify-between text-xs">
        <div>
            <span class="font-bold text-[#EC4899] block">Demo Credentials:</span>
            <span class="text-slate-600 dark:text-slate-300 font-medium">Email: <code class="font-bold text-slate-900 dark:text-white">test@mail.com</code></span><br>
            <span class="text-slate-600 dark:text-slate-300 font-medium">Password: <code class="font-bold text-slate-900 dark:text-white">password123</code></span>
        </div>
        <button type="button"
                onclick="document.getElementById('email').value='test@mail.com';document.getElementById('password').value='password123';"
                class="px-2.5 py-1.5 rounded-xl bg-gradient-to-r from-[#EC4899] to-[#D92687] text-white text-[11px] font-bold shadow-pink-glow transition">
            Auto Fill
        </button>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1" />
            <x-text-input id="email" class="block w-full text-sm rounded-2xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5"
                          type="email" name="email" :value="old('email', 'test@mail.com')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <x-input-label for="password" :value="__('Password')" class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider" />
                @if (Route::has('password.request'))
                    <a class="text-xs text-slate-500 dark:text-slate-400 hover:text-[#EC4899] font-medium" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <x-text-input id="password" class="block w-full text-sm rounded-2xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5"
                          type="password"
                          name="password"
                          required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded-lg border-slate-300 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-[#EC4899] shadow-xs focus:ring-pink-500" name="remember" checked>
                <span class="ms-2 text-xs text-slate-600 dark:text-slate-300 font-medium">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full py-3 rounded-2xl bg-gradient-to-r from-[#EC4899] to-[#D92687] hover:opacity-95 text-white text-xs font-black shadow-lg shadow-pink-500/30">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <!-- Register Link -->
        <div class="pt-3 text-center border-t border-slate-200 dark:border-[#23253F]">
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                Don't have an account yet?
                <a href="{{ route('register') }}" class="font-bold text-[#EC4899] hover:underline">
                    Create free account
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
