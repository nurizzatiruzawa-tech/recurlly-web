<section>
    <header class="mb-6">
        <h2 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">
            {{ __('Update Password') }}
        </h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4"
          onsubmit="const meta = document.querySelector('meta[name=\'csrf-token\']'); if (meta) { const t = this.querySelector('input[name=\'_token\']'); if (t) t.value = meta.content; }">
        @csrf
        @method('put')

        <!-- Current Password with Eye Toggle -->
        <div x-data="{ showCurrent: false }">
            <x-input-label for="update_password_current_password" :value="__('Current Password')" class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1 block" />
            <div class="relative">
                <input id="update_password_current_password"
                       name="current_password"
                       :type="showCurrent ? 'text' : 'password'"
                       class="block w-full text-xs font-semibold rounded-2xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5 pr-10 transition"
                       autocomplete="current-password" />
                
                <button type="button"
                        @click="showCurrent = !showCurrent"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 dark:hover:text-white transition focus:outline-none"
                        :title="showCurrent ? 'Hide password' : 'Show password'">
                    <!-- Eye open -->
                    <svg x-show="!showCurrent" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <!-- Eye slash -->
                    <svg x-show="showCurrent" x-cloak class="w-4 h-4 text-[#EC4899]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <!-- New Password with Eye Toggle -->
        <div x-data="{ showNew: false }">
            <x-input-label for="update_password_password" :value="__('New Password')" class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1 block" />
            <div class="relative">
                <input id="update_password_password"
                       name="password"
                       :type="showNew ? 'text' : 'password'"
                       class="block w-full text-xs font-semibold rounded-2xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5 pr-10 transition"
                       autocomplete="new-password" />
                
                <button type="button"
                        @click="showNew = !showNew"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 dark:hover:text-white transition focus:outline-none"
                        :title="showNew ? 'Hide password' : 'Show password'">
                    <!-- Eye open -->
                    <svg x-show="!showNew" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <!-- Eye slash -->
                    <svg x-show="showNew" x-cloak class="w-4 h-4 text-[#EC4899]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
        </div>

        <!-- Confirm Password with Eye Toggle -->
        <div x-data="{ showConfirm: false }">
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm New Password')" class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1 block" />
            <div class="relative">
                <input id="update_password_password_confirmation"
                       name="password_confirmation"
                       :type="showConfirm ? 'text' : 'password'"
                       class="block w-full text-xs font-semibold rounded-2xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5 pr-10 transition"
                       autocomplete="new-password" />
                
                <button type="button"
                        @click="showConfirm = !showConfirm"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 dark:hover:text-white transition focus:outline-none"
                        :title="showConfirm ? 'Hide password' : 'Show password'">
                    <!-- Eye open -->
                    <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <!-- Eye slash -->
                    <svg x-show="showConfirm" x-cloak class="w-4 h-4 text-[#EC4899]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
        </div>

        <!-- Submit & Status -->
        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                    class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-[#EC4899] to-[#D92687] hover:opacity-95 text-white text-xs font-black shadow-lg shadow-pink-500/30 transition">
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <div x-data="{ show: true }"
                     x-show="show"
                     x-transition
                     x-init="setTimeout(() => show = false, 3000)"
                     class="flex items-center gap-1.5 text-xs font-bold text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 px-3 py-1.5 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Password updated!</span>
                </div>
            @endif
        </div>
    </form>
</section>
