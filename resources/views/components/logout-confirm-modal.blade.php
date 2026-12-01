<!-- Global Logout Form -->
<form id="global-logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
    @csrf
</form>

<!-- Logout Confirmation Modal -->
<div x-cloak
     x-data
     x-show="$store.recurly.isLogoutModalOpen"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-title" role="dialog" aria-modal="true">
    
    <!-- Backdrop -->
    <div x-show="$store.recurly.isLogoutModalOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="$store.recurly.closeLogoutModal()"
         class="fixed inset-0 bg-black/75 backdrop-blur-sm transition-opacity"></div>

    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="$store.recurly.isLogoutModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-[#141525] text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-200 dark:border-[#272A45]">
            
            <div class="p-6 text-center">
                <!-- Icon -->
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-500 dark:text-rose-400 mb-4">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </div>

                <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight mb-2">Sign Out Confirmation</h3>
                <p class="text-sm text-slate-600 dark:text-slate-400 font-medium leading-relaxed px-4 mb-6">
                    Are you sure you want to log out of your <span class="font-bold text-slate-900 dark:text-white">Recurlly</span> account? You can always sign back in anytime.
                </p>

                <div class="flex flex-col sm:flex-row gap-2.5 sm:gap-3">
                    <button type="button"
                            @click="$store.recurly.closeLogoutModal()"
                            class="w-full sm:flex-1 py-3 px-4 rounded-xl border border-slate-200 dark:border-[#2B2E4E] bg-slate-100 dark:bg-[#1E2036] text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-[#252844] transition shadow-xs">
                        Cancel
                    </button>
                    <button type="button"
                            @click="$store.recurly.confirmLogout()"
                            class="w-full sm:flex-1 py-3 px-4 rounded-xl bg-gradient-to-r from-[#EC4899] to-[#D92687] hover:opacity-90 text-sm font-bold text-white transition shadow-lg shadow-pink-500/30">
                        Yes, Log Out
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
