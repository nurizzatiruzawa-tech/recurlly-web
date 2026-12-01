<!-- Delete Subscription Confirmation Modal -->
<div x-cloak
     x-data
     x-show="$store.recurly.isDeleteModalOpen"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-title" role="dialog" aria-modal="true">
    
    <!-- Backdrop -->
    <div x-show="$store.recurly.isDeleteModalOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="$store.recurly.closeDeleteModal()"
         class="fixed inset-0 bg-black/75 backdrop-blur-sm transition-opacity"></div>

    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="$store.recurly.isDeleteModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-[#141525] text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-200 dark:border-[#272A45]">
            
            <div class="p-6 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-500 dark:text-rose-400 mb-4">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>

                <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight mb-2">Delete Subscription</h3>
                <p class="text-sm text-slate-600 dark:text-slate-400 font-medium leading-relaxed px-2 mb-6">
                    Are you sure you want to delete <span class="font-bold text-slate-900 dark:text-white" x-text="$store.recurly.subToDelete?.name"></span>? This action is permanent and will remove it from all calculations.
                </p>

                <!-- Subscription Preview snippet -->
                <template x-if="$store.recurly.subToDelete">
                    <div class="mb-6 p-3.5 rounded-2xl border border-slate-200 dark:border-[#272A45] bg-slate-50 dark:bg-[#1A1C30] flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-base shadow-xs bg-white dark:bg-[#242742] text-slate-900 dark:text-white border border-slate-200 dark:border-white/10">
                                <span x-text="$store.recurly.subToDelete.name.charAt(0)"></span>
                            </div>
                            <div class="text-left">
                                <p class="text-xs font-black text-slate-900 dark:text-white" x-text="$store.recurly.subToDelete.name"></p>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 font-medium" x-text="$store.recurly.subToDelete.category"></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-black text-[#EC4899]" x-text="$store.recurly.formatCurrency($store.recurly.subToDelete.price)"></p>
                            <p class="text-[10px] text-slate-500" x-text="'/' + ($store.recurly.subToDelete.billing_cycle || $store.recurly.subToDelete.billingCycle || 'month')"></p>
                        </div>
                    </div>
                </template>

                <div class="flex flex-col sm:flex-row gap-2.5 sm:gap-3">
                    <button type="button"
                            @click="$store.recurly.closeDeleteModal()"
                            class="w-full sm:flex-1 py-3 px-4 rounded-xl border border-slate-200 dark:border-[#2B2E4E] bg-slate-100 dark:bg-[#1E2036] text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-[#252844] transition shadow-xs">
                        Keep Subscription
                    </button>
                    <button type="button"
                            @click="$store.recurly.confirmDelete()"
                            class="w-full sm:flex-1 py-3 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-sm font-bold text-white transition shadow-lg shadow-rose-600/30">
                        Confirm Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
