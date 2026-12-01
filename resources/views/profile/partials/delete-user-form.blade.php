<section class="space-y-4">
    <header>
        <h2 class="text-xl font-black text-rose-600 dark:text-rose-400 tracking-tight flex items-center gap-2">
            <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span>{{ __('Delete Account') }}</span>
        </h2>

        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400 font-medium leading-relaxed">
            {{ __('Once your account is deleted, all of your subscriptions, calculations, and profile data will be permanently wiped. Before proceeding, please ensure you want to erase all your records.') }}
        </p>
    </header>

    <div class="pt-2">
        <button type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                class="px-4 py-2.5 rounded-xl bg-rose-50 dark:bg-rose-600/15 hover:bg-rose-600 text-rose-600 dark:text-rose-400 hover:text-white border border-rose-200 dark:border-rose-500/30 text-xs font-black transition shadow-xs flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            <span>{{ __('Delete My Account') }}</span>
        </button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post"
              action="{{ route('profile.destroy') }}"
              class="p-6 sm:p-8 text-left"
              onsubmit="const meta = document.querySelector('meta[name=\'csrf-token\']'); if (meta) { const inp = this.querySelector('input[name=\'_token\']'); if (inp) inp.value = meta.content; }">
            @csrf
            @method('delete')

            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-500 dark:text-rose-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-black text-slate-900 dark:text-white tracking-tight">
                        {{ __('Are you sure you want to delete your account?') }}
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                        {{ __('This action is permanent and cannot be undone.') }}
                    </p>
                </div>
            </div>

            <p class="text-xs text-slate-600 dark:text-slate-300 font-medium leading-relaxed mb-6 p-3 rounded-2xl bg-slate-50 dark:bg-[#1A1C30] border border-slate-200 dark:border-[#272A45]">
                {{ __('Please enter your current account password to confirm account deletion.') }}
            </p>

            <!-- Password with Eye Toggle -->
            <div x-data="{ showDeletePass: false }" class="mb-6">
                <x-input-label for="delete_password" value="{{ __('Your Password') }}" class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1 block" />

                <div class="relative">
                    <input id="delete_password"
                           name="password"
                           :type="showDeletePass ? 'text' : 'password'"
                           class="block w-full text-xs font-semibold rounded-2xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 px-3.5 py-2.5 pr-10 transition"
                           placeholder="{{ __('Enter your password') }}"
                           required />

                    <button type="button"
                            @click="showDeletePass = !showDeletePass"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 dark:hover:text-white transition focus:outline-none"
                            :title="showDeletePass ? 'Hide password' : 'Show password'">
                        <!-- Eye open -->
                        <svg x-show="!showDeletePass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <!-- Eye slash -->
                        <svg x-show="showDeletePass" x-cloak class="w-4 h-4 text-rose-500 dark:text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-200 dark:border-[#23253F]">
                <button type="button"
                        x-on:click="$dispatch('close')"
                        class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-[#2B2E4E] bg-slate-100 dark:bg-[#1E2036] text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-[#252844] hover:text-slate-900 dark:hover:text-white transition">
                    {{ __('Cancel') }}
                </button>

                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-xs font-black text-white shadow-lg shadow-rose-600/30 transition">
                    {{ __('Permanently Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
