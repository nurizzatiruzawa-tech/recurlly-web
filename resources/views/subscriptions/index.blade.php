<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data>
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Subscriptions</h1>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1">
                    Manage all your active and paused recurring subscriptions with full CRUD control.
                </p>
            </div>

            <!-- Create / Add Subscription Button -->
            <button type="button"
                    @click="$store.recurly.openCreateModal()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-gradient-to-r from-[#EC4899] to-[#D92687] hover:opacity-95 text-white text-xs font-black transition-all shadow-lg shadow-pink-500/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span>Add Subscription</span>
            </button>
        </div>

        <!-- Controls: Search & Status Filters -->
        <div class="bg-white dark:bg-[#141525] rounded-3xl p-4 sm:p-5 border border-slate-200 dark:border-[#272A45] shadow-xl mb-6 space-y-4">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <!-- Search Input -->
                <div class="relative w-full sm:max-w-md">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text"
                           x-model="$store.recurly.searchQuery"
                           placeholder="Search subscriptions by name..."
                           class="w-full text-xs font-medium rounded-2xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 pl-10 pr-8 py-2.5 transition" />
                    <button type="button"
                            x-show="$store.recurly.searchQuery.length > 0"
                            @click="$store.recurly.searchQuery = ''"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-700 dark:text-slate-500 dark:hover:text-white">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Status Filter Pills -->
                <div class="flex items-center bg-slate-100 dark:bg-[#10111F] p-1 rounded-2xl w-full sm:w-auto border border-slate-200 dark:border-[#23253F]">
                    <template x-for="status in ['all', 'active', 'inactive']" :key="status">
                        <button type="button"
                                @click="$store.recurly.statusFilter = status"
                                class="flex-1 sm:flex-none px-4 py-1.5 rounded-xl text-xs font-bold capitalize transition-all"
                                :class="$store.recurly.statusFilter === status ? 'bg-gradient-to-r from-[#EC4899] to-[#D92687] text-white shadow-md shadow-pink-500/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                x-text="status">
                        </button>
                    </template>
                </div>
            </div>

            <!-- Category Pills Bar -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 pt-1 text-xs">
                <template x-for="cat in ['All', 'Entertainment', 'AI & Tech', 'Productivity', 'Music', 'Cloud', 'Design', 'Utility']" :key="cat">
                    <button type="button"
                            @click="$store.recurly.selectedCategory = cat"
                            class="px-3.5 py-1.5 rounded-full font-bold whitespace-nowrap transition-all border text-xs"
                            :class="$store.recurly.selectedCategory === cat ? 'bg-[#EC4899] border-[#EC4899] text-white shadow-pink-glow' : 'bg-slate-100 dark:bg-[#181A2E] border-slate-200 dark:border-[#2A2D4A] text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-[#20233B]'"
                            x-text="cat">
                    </button>
                </template>
            </div>
        </div>

        <!-- Subscriptions List Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <template x-for="sub in $store.recurly.filteredSubscriptions" :key="sub.id">
                <div class="rounded-[28px] p-6 border border-slate-200 dark:border-[#272A45] bg-white dark:bg-[#141525] hover:border-pink-500/40 shadow-xl transition-all duration-200 flex flex-col justify-between">
                    
                    <div>
                        <!-- Header with Initial/Logo and Toggle Active -->
                        <div class="flex items-start justify-between gap-3 mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-black text-lg text-slate-900 dark:text-white shadow-xs bg-slate-100 dark:bg-[#1E2036] border border-slate-200 dark:border-white/10">
                                    <span x-text="sub.name.charAt(0)"></span>
                                </div>
                                <div>
                                    <h3 class="text-base font-black text-slate-900 dark:text-white tracking-tight" x-text="sub.name"></h3>
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 dark:bg-[#1E2036] text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-[#2B2E4E] mt-0.5"
                                          x-text="sub.category"></span>
                                </div>
                            </div>

                            <!-- Toggle Active/Inactive -->
                            <button type="button"
                                    @click="$store.recurly.toggleActive(sub)"
                                    :title="sub.is_active || sub.isActive ? 'Pause subscription' : 'Activate subscription'"
                                    class="px-2.5 py-1 rounded-full text-[10px] font-extrabold flex items-center gap-1.5 transition shadow-xs"
                                    :class="(sub.is_active || sub.isActive) ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/25' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-300 dark:border-slate-700 hover:bg-slate-300 dark:hover:bg-slate-700'">
                                <span class="w-1.5 h-1.5 rounded-full" :class="(sub.is_active || sub.isActive) ? 'bg-emerald-500 dark:bg-emerald-400' : 'bg-slate-500'"></span>
                                <span x-text="(sub.is_active || sub.isActive) ? 'Active' : 'Paused'"></span>
                            </button>
                        </div>

                        <!-- Price & Plan Info -->
                        <div class="mb-4">
                            <div class="flex items-baseline gap-1">
                                <span class="text-2xl font-black text-slate-900 dark:text-white" x-text="$store.recurly.formatCurrency(sub.price)"></span>
                                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400" x-text="'/' + (sub.billing_cycle || sub.billingCycle)"></span>
                            </div>

                            <div class="mt-2 space-y-1 text-xs text-slate-500 dark:text-slate-400 font-medium">
                                <p class="flex items-center justify-between">
                                    <span class="text-slate-500">Renewal Date:</span>
                                    <span class="font-bold text-slate-800 dark:text-slate-200" x-text="sub.renewal_date || sub.renewalDate || sub.next_billing_date || 'N/A'"></span>
                                </p>
                                <p class="flex items-center justify-between">
                                    <span class="text-slate-500">Payment:</span>
                                    <span class="text-slate-700 dark:text-slate-300" x-text="sub.payment_method || sub.paymentMethod || 'Visa •••• 4242'"></span>
                                </p>
                            </div>

                            <template x-if="sub.notes">
                                <p class="text-[11px] text-slate-600 dark:text-slate-300 italic mt-3 bg-slate-50 dark:bg-[#1A1C30] p-2.5 rounded-xl border border-slate-200 dark:border-[#272A45]" x-text="sub.notes"></p>
                            </template>
                        </div>
                    </div>

                    <!-- Functional CRUD Buttons (Update, Delete with Confirmation) -->
                    <div class="pt-3 border-t border-slate-200 dark:border-[#23253F] flex items-center gap-2">
                        <!-- Update / Edit Button -->
                        <button type="button"
                                @click="$store.recurly.openEditModal(sub)"
                                class="flex-1 py-2 px-3 rounded-xl bg-slate-100 dark:bg-[#1D1F34] hover:bg-slate-200 dark:hover:bg-[#252844] border border-slate-200 dark:border-[#2B2E4E] text-xs font-bold text-slate-700 dark:text-slate-200 flex items-center justify-center gap-1.5 transition shadow-xs">
                            <svg class="w-3.5 h-3.5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                            <span>Edit</span>
                        </button>

                        <!-- Delete Button (Confirmation required!) -->
                        <button type="button"
                                @click="$store.recurly.openDeleteModal(sub)"
                                class="py-2 px-3.5 rounded-xl bg-rose-50 dark:bg-rose-500/10 hover:bg-rose-100 dark:hover:bg-rose-500/20 border border-rose-200 dark:border-rose-500/30 text-xs font-bold text-rose-600 dark:text-rose-400 flex items-center justify-center gap-1.5 transition shadow-xs"
                                title="Delete subscription">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Delete</span>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Empty State -->
        <div x-show="$store.recurly.filteredSubscriptions.length === 0" class="text-center py-16 bg-white dark:bg-[#141525] rounded-3xl border border-slate-200 dark:border-[#272A45] p-8 shadow-xl">
            <div class="w-16 h-16 rounded-2xl bg-pink-500/10 text-[#EC4899] mx-auto flex items-center justify-center mb-4 border border-pink-500/20">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-lg font-black text-slate-900 dark:text-white mb-1">No subscriptions found</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium max-w-sm mx-auto mb-5">
                Try adjusting your search query or filters, or add a brand new subscription.
            </p>
            <button type="button"
                    @click="$store.recurly.openCreateModal()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-gradient-to-r from-[#EC4899] to-[#D92687] text-white text-xs font-black shadow-lg shadow-pink-500/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span>Add Your First Subscription</span>
            </button>
        </div>

    </div>
</x-app-layout>
