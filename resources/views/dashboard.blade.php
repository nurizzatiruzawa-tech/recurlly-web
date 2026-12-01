<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data>
        
        <!-- Welcome & Quick Add Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#EC4899] animate-pulse shadow-pink-glow"></span>
                    <span class="text-xs font-black uppercase tracking-wider text-slate-500 dark:text-[#A1A1BA]">Live Workspace</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-slate-900 dark:text-white tracking-tight">
                    Welcome back, {{ Auth::user()->name ?? 'User' }}! 👋
                </h1>
                <p class="text-sm text-slate-600 dark:text-slate-400 font-medium mt-1">
                    Here's a breakdown of your recurring subscriptions and upcoming renewals.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('explore') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white dark:bg-[#16172A] border border-slate-200 dark:border-[#262942] text-xs font-bold text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-[#1E2036] hover:border-pink-500/30 transition shadow-xs">
                    <svg class="w-4 h-4 text-[#EC4899]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    <span>Explore Apps</span>
                </a>

            </div>
        </div>

        <!-- Hero Balance & Metrics Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Hero Balance Card -->
            <div class="lg:col-span-2 rounded-[32px] p-8 text-slate-900 dark:text-white relative overflow-hidden shadow-2xl border border-pink-200 dark:border-pink-500/30 bg-gradient-to-br from-pink-50 via-white to-purple-50 dark:from-[#1F1735] dark:via-[#16172A] dark:to-[#0E0F1E] flex flex-col justify-between min-h-[220px] transition-colors duration-200">
                <div class="absolute -right-10 -bottom-10 w-56 h-56 rounded-full bg-pink-500/15 dark:bg-pink-600/20 blur-3xl pointer-events-none"></div>
                <div class="absolute right-32 top-4 w-32 h-32 rounded-full bg-purple-500/15 dark:bg-purple-600/20 blur-2xl pointer-events-none"></div>

                <div class="flex items-center justify-between relative z-10">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#EC4899]">Monthly Projected Spend</span>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Synchronized with mobile API & database</p>
                    </div>
                    <div class="px-3 py-1 rounded-full bg-slate-900/5 dark:bg-white/10 border border-slate-200 dark:border-white/10 backdrop-blur-md text-xs font-extrabold text-slate-800 dark:text-white">
                        <span x-text="$store.recurly.stats.activeCount || 0"></span> Active Plans
                    </div>
                </div>

                <div class="my-4 relative z-10">
                    <h2 class="text-4xl sm:text-5xl font-black tracking-tight text-slate-900 dark:text-white drop-shadow-sm"
                        x-text="$store.recurly.formatCurrency($store.recurly.stats.monthlyTotal || 0)">
                        $0.00
                    </h2>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-slate-200 dark:border-white/10 relative z-10 text-xs font-semibold text-slate-600 dark:text-slate-300">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#EC4899] shadow-pink-glow"></span>
                        <span>Annual Est: <strong class="text-slate-900 dark:text-white" x-text="$store.recurly.formatCurrency($store.recurly.stats.yearlyTotal || 0)"></strong></span>
                    </div>
                    <a href="{{ route('insights') }}" class="inline-flex items-center gap-1 text-[#EC4899] hover:text-pink-600 dark:hover:text-pink-300 font-bold transition">
                        <span>View Analytics & Insights</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Explore Discovery Widget Card -->
            <div class="rounded-[32px] p-6 bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] shadow-xl flex flex-col justify-between transition-colors duration-200">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-pink-500/10 border border-pink-500/20 flex items-center justify-center text-[#EC4899]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-slate-900 dark:text-white tracking-tight">Explore Popular Apps</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Discover 18+ services</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed font-medium mb-4">
                        Browse verified presets from Netflix, ChatGPT, Spotify, Disney+, Claude Pro, and Canva with 1-click plan selection.
                    </p>
                </div>

                <a href="{{ route('explore') }}"
                   class="w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-[#EC4899] to-[#D92687] hover:opacity-90 text-white text-xs font-black text-center flex items-center justify-center gap-2 transition shadow-lg shadow-pink-500/25">
                    <span>Explore Apps & Plans</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Upcoming Renewals Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">Upcoming Renewals</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Upcoming payments due soon</p>
                </div>
                <a href="{{ route('subscriptions.index') }}" class="text-xs font-bold text-[#EC4899] hover:underline flex items-center gap-1">
                    <span>View all subscriptions</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <!-- Renewals Grid (Shown if active subscriptions exist) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" x-show="$store.recurly.subscriptions.filter(s => s.is_active || s.isActive).length > 0">
                <template x-for="sub in $store.recurly.subscriptions.filter(s => s.is_active || s.isActive).slice(0, 4)" :key="'upcoming-' + sub.id">
                    <div class="p-5 rounded-3xl bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] shadow-xl flex flex-col justify-between hover:border-pink-500/40 transition-all duration-200">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center font-black text-base shadow-xs bg-slate-100 dark:bg-[#1E2036] border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white">
                                <span x-text="sub.name.charAt(0)"></span>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold"
                                  :class="(sub.days_left || sub.daysLeft) <= 7 ? 'bg-pink-500/15 text-[#EC4899] border border-pink-500/30' : 'bg-slate-100 dark:bg-[#1E2036] text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-[#2B2E4E]'"
                                  x-text="((sub.days_left !== undefined ? sub.days_left : sub.daysLeft) > 0 ? (sub.days_left || sub.daysLeft) + ' days left' : 'Due today')">
                            </span>
                        </div>

                        <div>
                            <h4 class="text-sm font-black text-slate-900 dark:text-white truncate" x-text="sub.name"></h4>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium truncate" x-text="sub.category + ' • ' + (sub.payment_method || sub.paymentMethod || 'Card')"></p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-200 dark:border-[#23253F] flex items-center justify-between">
                            <span class="text-sm font-black text-[#EC4899]" x-text="$store.recurly.formatCurrency(sub.price)"></span>
                            <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400" x-text="'/' + (sub.billing_cycle || sub.billingCycle)"></span>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Empty Renewals State -->
            <div x-show="$store.recurly.subscriptions.filter(s => s.is_active || s.isActive).length === 0"
                 class="p-6 rounded-3xl bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] text-center text-xs text-slate-500 dark:text-slate-400 font-medium">
                No active renewals scheduled yet. Add a subscription to track upcoming billing dates.
            </div>
        </div>

        <!-- All Subscriptions Section -->
        <div class="mb-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                <div>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">Your Subscriptions</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Click on any card to edit, pause or manage</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button"
                            @click="$store.recurly.openCreateModal()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white dark:bg-[#1A1C30] border border-slate-200 dark:border-[#2B2E4E] text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-slate-900 dark:hover:text-white hover:border-[#EC4899]/50 shadow-xs transition">
                        <svg class="w-4 h-4 text-[#EC4899]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        <span>Add New Plan</span>
                    </button>
                </div>
            </div>

            <!-- Subscriptions Grid (When subscriptions > 0) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" x-show="$store.recurly.subscriptions.length > 0">
                <template x-for="sub in $store.recurly.subscriptions" :key="sub.id">
                    <div class="rounded-[28px] p-6 border border-slate-200 dark:border-[#272A45] bg-white dark:bg-[#141525] hover:border-pink-500/40 shadow-xl transition-all duration-200 relative group flex flex-col justify-between">
                        
                        <!-- Top Row: Icon, Title & Status -->
                        <div>
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-black text-lg text-slate-900 dark:text-white shadow-xs bg-slate-100 dark:bg-[#1E2036] border border-slate-200 dark:border-white/10">
                                        <span x-text="sub.name.charAt(0)"></span>
                                    </div>
                                    <div>
                                        <h4 class="text-base font-black text-slate-900 dark:text-white tracking-tight leading-snug" x-text="sub.name"></h4>
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 dark:bg-[#1E2036] text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-[#2B2E4E] mt-0.5"
                                              x-text="sub.category"></span>
                                    </div>
                                </div>

                                <!-- Status Badge -->
                                <button type="button"
                                        @click="$store.recurly.toggleActive(sub)"
                                        :title="sub.is_active || sub.isActive ? 'Click to Pause' : 'Click to Activate'"
                                        class="px-2.5 py-1 rounded-full text-[10px] font-extrabold flex items-center gap-1 transition shadow-xs"
                                        :class="(sub.is_active || sub.isActive) ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/25' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-300 dark:border-slate-700 hover:bg-slate-300 dark:hover:bg-slate-700'">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="(sub.is_active || sub.isActive) ? 'bg-emerald-500 dark:bg-emerald-400' : 'bg-slate-500'"></span>
                                    <span x-text="(sub.is_active || sub.isActive) ? 'Active' : 'Paused'"></span>
                                </button>
                            </div>

                            <!-- Price & Details -->
                            <div class="mb-4">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-2xl font-black text-slate-900 dark:text-white" x-text="$store.recurly.formatCurrency(sub.price)"></span>
                                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400" x-text="'/' + (sub.billing_cycle || sub.billingCycle)"></span>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1 flex items-center gap-1.5">
                                    <span>Renews on: <strong class="text-slate-800 dark:text-slate-200" x-text="sub.renewal_date || sub.renewalDate || sub.next_billing_date || 'N/A'"></strong></span>
                                </p>
                                <p class="text-[11px] text-slate-500 font-medium mt-0.5" x-text="'Payment: ' + (sub.payment_method || sub.paymentMethod || 'Visa •••• 4242')"></p>
                                
                                <template x-if="sub.notes">
                                    <p class="text-[11px] text-slate-600 dark:text-slate-300 italic mt-2 bg-slate-50 dark:bg-[#1A1C30] p-2.5 rounded-xl border border-slate-200 dark:border-[#272A45]" x-text="sub.notes"></p>
                                </template>
                            </div>
                        </div>

                        <!-- Action Buttons: Update & Delete (With Confirmation) -->
                        <div class="pt-3 border-t border-slate-200 dark:border-[#23253F] flex items-center justify-between gap-2">
                            <button type="button"
                                    @click="$store.recurly.openEditModal(sub)"
                                    class="flex-1 py-2 px-3 rounded-xl bg-slate-100 dark:bg-[#1D1F34] hover:bg-slate-200 dark:hover:bg-[#252844] border border-slate-200 dark:border-[#2B2E4E] text-xs font-bold text-slate-700 dark:text-slate-200 flex items-center justify-center gap-1.5 transition shadow-xs">
                                <svg class="w-3.5 h-3.5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                                <span>Edit Plan</span>
                            </button>

                            <button type="button"
                                    @click="$store.recurly.openDeleteModal(sub)"
                                    class="py-2 px-3 rounded-xl bg-rose-50 dark:bg-rose-500/10 hover:bg-rose-100 dark:hover:bg-rose-500/20 border border-rose-200 dark:border-rose-500/30 text-xs font-bold text-rose-600 dark:text-rose-400 flex items-center justify-center gap-1 transition shadow-xs"
                                    title="Delete with confirmation">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <span>Delete</span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Empty State for Dashboard when 0 subscriptions -->
            <div x-show="$store.recurly.subscriptions.length === 0" class="text-center py-14 bg-white dark:bg-[#141525] rounded-3xl border border-slate-200 dark:border-[#272A45] p-8 shadow-xl">
                <div class="w-16 h-16 rounded-2xl bg-pink-500/10 text-[#EC4899] mx-auto flex items-center justify-center mb-4 border border-pink-500/20">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                <h3 class="text-lg font-black text-slate-900 dark:text-white mb-1">No subscriptions added yet</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium max-w-sm mx-auto mb-6">
                    You haven't added any subscriptions yet. Explore our popular app presets or manually create your first subscription plan.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('explore') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-2xl bg-slate-100 dark:bg-[#1E2036] hover:bg-slate-200 dark:hover:bg-[#252844] border border-slate-200 dark:border-[#2B2E4E] text-slate-800 dark:text-white text-xs font-bold transition shadow-xs">
                        <svg class="w-4 h-4 text-[#EC4899]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span>Explore Popular Apps</span>
                    </a>
                    <button type="button"
                            @click="$store.recurly.openCreateModal()"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-2xl bg-gradient-to-r from-[#EC4899] to-[#D92687] text-white text-xs font-black shadow-lg shadow-pink-500/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        <span>Add Your First Subscription</span>
                    </button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
