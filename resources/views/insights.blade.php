<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data>
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="p-1 rounded-lg bg-pink-500/10 text-[#EC4899] border border-pink-500/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                        </svg>
                    </span>
                    <span class="text-xs font-black uppercase tracking-wider text-slate-500 dark:text-[#A1A1BA]">Financial Overview</span>
                </div>
                <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Monthly Insights</h1>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1">
                    Analytics, spending distributions, and subscription budget optimization.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('subscriptions.index') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl bg-white dark:bg-[#16172A] border border-slate-200 dark:border-[#262942] text-xs font-bold text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-[#1E2036] shadow-xs transition">
                    <span>Manage Plans</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- 4 Key Metrics Overview -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <!-- Monthly Total -->
            <div class="p-6 rounded-3xl bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] shadow-xl flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Monthly Total</span>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white mt-2 tracking-tight"
                        x-text="$store.recurly.formatCurrency($store.recurly.stats.monthlyTotal)">
                        ${{ number_format($monthlySpend, 2) }}
                    </h3>
                </div>
                <p class="text-[11px] font-bold text-[#EC4899] mt-4 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#EC4899] shadow-pink-glow"></span>
                    <span>Active recurring cost</span>
                </p>
            </div>

            <!-- Annual Estimate -->
            <div class="p-6 rounded-3xl bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] shadow-xl flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Annual Estimate</span>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white mt-2 tracking-tight"
                        x-text="$store.recurly.formatCurrency($store.recurly.stats.yearlyTotal)">
                        ${{ number_format($yearlyEstimate, 2) }}
                    </h3>
                </div>
                <p class="text-[11px] font-bold text-emerald-600 dark:text-emerald-400 mt-4 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
                    <span>12-Month outlook</span>
                </p>
            </div>

            <!-- Active Plans Count -->
            <div class="p-6 rounded-3xl bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] shadow-xl flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Active Plans</span>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white mt-2 tracking-tight"
                        x-text="($store.recurly.stats.activeCount || 0) + ' Plans'">
                        {{ $activeCount }} Plans
                    </h3>
                </div>
                <p class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mt-4 flex items-center gap-1">
                    <span>Total tracked: </span>
                    <strong class="text-slate-900 dark:text-white" x-text="$store.recurly.stats.totalCount || $store.recurly.subscriptions.length"></strong>
                </p>
            </div>

            <!-- Average Cost Per Day -->
            <div class="p-6 rounded-3xl bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] shadow-xl flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Daily Average</span>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white mt-2 tracking-tight"
                        x-text="$store.recurly.formatCurrency(($store.recurly.stats.monthlyTotal || 0) / 30)">
                        ${{ number_format($monthlySpend / 30, 2) }}
                    </h3>
                </div>
                <p class="text-[11px] font-bold text-purple-600 dark:text-purple-400 mt-4 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-purple-500 dark:bg-purple-400"></span>
                    <span>Across all active services</span>
                </p>
            </div>
        </div>

        <!-- Smart Optimization Banner -->
        <div class="mb-8 p-5 rounded-3xl bg-pink-50/70 dark:bg-[#19152B] border border-pink-200 dark:border-pink-500/30 flex items-start sm:items-center gap-4 shadow-xl shadow-pink-500/5">
            <div class="w-12 h-12 rounded-2xl bg-pink-500/10 flex items-center justify-center shrink-0 text-[#EC4899] border border-pink-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-black text-slate-900 dark:text-white">Optimization & Savings Recommendation</h4>
                <p class="text-xs text-slate-600 dark:text-slate-300 font-medium leading-relaxed mt-0.5">
                    Switching your high-cost monthly plans (such as Adobe Creative Cloud or OpenAI) to annual billing cycles typically unlocks <strong class="text-[#EC4899]">15% to 20% in savings</strong>, saving you approximately <strong class="text-slate-900 dark:text-white">$140+ per year</strong>.
                </p>
            </div>
        </div>

        <!-- Two Columns: Category Breakdown & Top Spenders -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Category Breakdown -->
            <div class="p-6 sm:p-7 rounded-3xl bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] shadow-xl">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-black text-slate-900 dark:text-white tracking-tight">Spending by Category</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Distribution of recurring costs</p>
                    </div>
                    <span class="text-xs font-bold text-slate-500 dark:text-slate-400" x-text="($store.recurly.stats.categories?.length || 0) + ' categories'"></span>
                </div>

                <div class="space-y-5">
                    <template x-for="cat in $store.recurly.stats.categories" :key="cat.name">
                        <div>
                            <div class="flex items-center justify-between text-xs mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full"
                                          :class="{
                                            'bg-[#EC4899]': cat.name === 'Design',
                                            'bg-[#8B5CF6]': cat.name === 'Productivity',
                                            'bg-[#10B981]': cat.name === 'Music',
                                            'bg-[#F43F5E]': cat.name === 'Entertainment',
                                            'bg-[#06B6D4]': cat.name === 'Cloud',
                                            'bg-[#F59E0B]': cat.name === 'Utility'
                                          }"></span>
                                    <span class="font-bold text-slate-900 dark:text-white text-sm" x-text="cat.name"></span>
                                    <span class="text-slate-500 dark:text-slate-400 text-xs" x-text="'(' + cat.count + ' plans)'"></span>
                                </div>
                                <div class="text-right">
                                    <span class="font-black text-slate-900 dark:text-white" x-text="$store.recurly.formatCurrency(cat.total)"></span>
                                    <span class="text-[#EC4899] ml-1 font-bold" x-text="'(' + cat.percentage + '%)'"></span>
                                </div>
                            </div>

                            <!-- Progress Bar -->
                            <div class="w-full h-2.5 rounded-full bg-slate-200 dark:bg-[#1F2138] overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500 shadow-sm"
                                     :style="'width: ' + cat.percentage + '%; background-color: ' + (
                                        cat.name === 'Design' ? '#EC4899' :
                                        cat.name === 'Productivity' ? '#8B5CF6' :
                                        cat.name === 'Music' ? '#10B981' :
                                        cat.name === 'Entertainment' ? '#F43F5E' :
                                        cat.name === 'Cloud' ? '#06B6D4' : '#F59E0B'
                                     )"></div>
                            </div>
                        </div>
                    </template>

                    <div x-show="!$store.recurly.stats.categories || $store.recurly.stats.categories.length === 0"
                         class="text-xs text-slate-500 dark:text-slate-400 py-6 text-center font-medium">
                        No category data yet. Add subscriptions to generate category distribution charts.
                    </div>
                </div>
            </div>

            <!-- Top 3 Highest Cost Subscriptions -->
            <div class="p-6 sm:p-7 rounded-3xl bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] shadow-xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-black text-slate-900 dark:text-white tracking-tight">Highest Cost Subscriptions</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Top monthly financial commitments</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-pink-500/10 text-[#EC4899] text-[10px] font-extrabold border border-pink-500/20">
                            High Priority
                        </span>
                    </div>

                    <div class="space-y-3.5">
                        <template x-for="(sub, idx) in $store.recurly.subscriptions.filter(s => s.is_active || s.isActive).sort((a,b) => b.price - a.price).slice(0, 3)" :key="'top-' + sub.id">
                            <div class="p-4 rounded-2xl border border-slate-200 dark:border-[#272A45] bg-slate-50 dark:bg-[#1A1C30] flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-white dark:bg-[#242742] border border-slate-200 dark:border-white/10 flex items-center justify-center font-black text-xs text-slate-900 dark:text-white shadow-xs">
                                        <span x-text="'#' + (idx + 1)"></span>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-black text-slate-900 dark:text-white" x-text="sub.name"></h4>
                                        <p class="text-[10px] text-slate-500 dark:text-slate-400 font-medium" x-text="sub.category + ' • ' + (sub.billing_cycle || sub.billingCycle)"></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm font-black text-[#EC4899]" x-text="$store.recurly.formatCurrency(sub.price)"></span>
                                    <button type="button"
                                            @click="$store.recurly.openEditModal(sub)"
                                            class="block text-[10px] text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:underline font-bold mt-0.5">
                                        Edit plan
                                    </button>
                                </div>
                            </div>
                        </template>

                    <div x-show="!$store.recurly.subscriptions || $store.recurly.subscriptions.filter(s => s.is_active || s.isActive).length === 0"
                         class="text-xs text-slate-500 dark:text-slate-400 py-6 text-center font-medium">
                        No active subscriptions yet. Add a plan to see your highest recurring commitments.
                    </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-200 dark:border-[#23253F]">
                    <a href="{{ route('subscriptions.index') }}"
                       class="w-full py-2.5 px-4 rounded-2xl bg-gradient-to-r from-[#EC4899] to-[#D92687] hover:opacity-90 text-white text-xs font-black text-center flex items-center justify-center gap-2 transition shadow-lg shadow-pink-500/25">
                        <span>Review All Recurring Outflows</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>

        </div>

    </div>
</x-app-layout>
