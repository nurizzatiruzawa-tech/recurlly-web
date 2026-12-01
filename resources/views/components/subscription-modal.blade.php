<!-- Add / Edit Subscription Modal (Dark Theme) -->
<div x-cloak
     x-data
     x-show="$store.recurly.isModalOpen"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-title" role="dialog" aria-modal="true">
    
    <!-- Backdrop -->
    <div x-show="$store.recurly.isModalOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="$store.recurly.closeModal()"
         class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity"></div>

    <div class="flex min-h-screen items-center justify-center p-3 sm:p-0 text-center">
        <div x-show="$store.recurly.isModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-[#141525] text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl border border-slate-200 dark:border-[#272A45] max-h-[88vh] flex flex-col text-slate-900 dark:text-white">
            
            <!-- Modal Header -->
            <div class="px-6 py-5 border-b border-slate-200 dark:border-[#242742] flex items-center justify-between bg-slate-50 dark:bg-[#111220] shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-pink-500/10 border border-pink-500/20 flex items-center justify-center text-[#EC4899]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-900 dark:text-white tracking-tight"
                            x-text="$store.recurly.modalMode === 'create' ? 'Add New Subscription' : 'Edit Subscription'"></h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Keep track of price, cycle and renewal date</p>
                    </div>
                </div>
                <button type="button"
                        @click="$store.recurly.closeModal()"
                        class="w-8 h-8 rounded-full flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200 dark:hover:bg-[#1E2036] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="p-6 space-y-4 overflow-y-auto flex-1 min-h-0">
                <!-- Live Card Preview -->
                <div class="rounded-2xl p-4 transition-colors duration-200 border border-pink-200 dark:border-white/10 shadow-lg flex items-center justify-between bg-gradient-to-r from-pink-50 to-purple-50 dark:from-[#1E2038] dark:to-[#262947]">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-white dark:bg-white/10 border border-slate-200 dark:border-white/15 flex items-center justify-center font-black text-xl text-slate-900 dark:text-white shadow-xs">
                            <span x-text="($store.recurly.formData.name || 'S').charAt(0)"></span>
                        </div>
                        <div>
                            <p class="text-sm font-black text-slate-900 dark:text-white" x-text="$store.recurly.formData.name || 'Subscription Title'"></p>
                            <p class="text-[11px] font-semibold text-slate-600 dark:text-slate-300" x-text="$store.recurly.formData.category + ' • ' + ($store.recurly.formData.payment_method || 'Payment')"></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-base font-black text-[#EC4899]"
                           x-text="$store.recurly.formatCurrency($store.recurly.formData.price || 0)"></p>
                        <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400" x-text="'/' + $store.recurly.formData.billing_cycle"></p>
                    </div>
                </div>

                <!-- Form Fields -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Subscription Name <span class="text-[#EC4899]">*</span>
                    </label>
                    <input type="text"
                           x-model="$store.recurly.formData.name"
                           placeholder="e.g. Netflix, Spotify, Adobe"
                           class="w-full text-sm font-medium rounded-xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5 transition" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                            Price Amount <span class="text-[#EC4899]">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-bold text-[#EC4899]"
                                  x-text="$store.recurly.currency"></span>
                            <input type="number"
                                   step="0.01"
                                   x-model="$store.recurly.formData.price"
                                   placeholder="0.00"
                                   class="w-full text-sm font-bold rounded-xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 pl-14 pr-3.5 py-2.5 transition" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                            Currency
                        </label>
                        <select x-model="$store.recurly.formData.currency"
                                class="w-full text-sm font-medium rounded-xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5 transition">
                            <option value="USD">USD ($)</option>
                            <option value="MYR">MYR (RM)</option>
                            <option value="EUR">EUR (€)</option>
                            <option value="GBP">GBP (£)</option>
                            <option value="SGD">SGD (S$)</option>
                            <option value="AUD">AUD (A$)</option>
                            <option value="CAD">CAD (CA$)</option>
                            <option value="JPY">JPY (¥)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                            Category
                        </label>
                        <select x-model="$store.recurly.formData.category"
                                class="w-full text-sm font-medium rounded-xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5 transition">
                            <option value="Entertainment">Entertainment</option>
                            <option value="AI & Tech">AI & Tech</option>
                            <option value="Productivity">Productivity</option>
                            <option value="Music">Music</option>
                            <option value="Design">Design</option>
                            <option value="Cloud">Cloud</option>
                            <option value="Utility">Utility</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                            Billing Cycle
                        </label>
                        <select x-model="$store.recurly.formData.billing_cycle"
                                class="w-full text-sm font-medium rounded-xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5 transition">
                            <option value="monthly">Monthly</option>
                            <option value="yearly">Yearly</option>
                            <option value="weekly">Weekly</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                            Next Renewal Date
                        </label>
                        <input type="date"
                               x-model="$store.recurly.formData.renewal_date"
                               class="w-full text-sm font-medium rounded-xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5 transition" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                            Payment Method
                        </label>
                        <input type="text"
                               x-model="$store.recurly.formData.payment_method"
                               placeholder="e.g. Visa •••• 4242, Apple Pay"
                               class="w-full text-sm font-medium rounded-xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5 transition" />
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Notes / Plan Details (Optional)
                    </label>
                    <textarea rows="2"
                              x-model="$store.recurly.formData.notes"
                              placeholder="e.g. Shared family account, discount code applied"
                              class="w-full text-sm font-medium rounded-xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5 transition"></textarea>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 bg-slate-50 dark:bg-[#111220] border-t border-slate-200 dark:border-[#242742] flex items-center justify-end gap-3 shrink-0">
                <button type="button"
                        @click="$store.recurly.closeModal()"
                        class="py-2.5 px-4 rounded-xl border border-slate-200 dark:border-[#2B2E4E] bg-white dark:bg-[#1E2036] text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-[#252844] transition shadow-xs">
                    Cancel
                </button>
                <button type="button"
                        @click="$store.recurly.saveSubscription()"
                        class="py-2.5 px-6 rounded-xl bg-gradient-to-r from-[#EC4899] to-[#D92687] hover:opacity-95 text-xs font-bold text-white transition shadow-lg shadow-pink-500/30 flex items-center gap-2">
                    <span x-text="$store.recurly.modalMode === 'create' ? 'Create Subscription' : 'Save Changes'"></span>
                </button>
            </div>
        </div>
    </div>
</div>
