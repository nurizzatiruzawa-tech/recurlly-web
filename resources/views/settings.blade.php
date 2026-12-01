<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
         x-data="{
            pushAlerts: true,
            emailDigest: true,
            apiTestResult: null,
            apiTesting: false,
            async testApi() {
                this.apiTesting = true;
                try {
                    const res = await window.axios.get('/api/test-connection');
                    this.apiTestResult = res.data;
                    $store.recurly.notify('API Connection verified successfully!', 'success');
                } catch (e) {
                    this.apiTestResult = { status: 'error', message: 'Failed to connect to API' };
                    $store.recurly.notify('API Connection test failed', 'error');
                } finally {
                    this.apiTesting = false;
                }
            }
         }">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Settings & Preferences</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1">
                Manage your account credentials, display currency, alert settings, and mobile sync API.
            </p>
        </div>

        <div class="space-y-6">
            
            <!-- Account Card -->
            <div class="p-6 sm:p-7 rounded-3xl bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] shadow-xl transition-colors duration-200">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#EC4899] to-[#D92687] flex items-center justify-center font-black text-2xl text-white shadow-lg shadow-pink-500/30">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-slate-900 dark:text-white">{{ Auth::user()->name ?? 'User' }}</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">{{ Auth::user()->email ?? '' }}</p>
                            <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-pink-500/10 text-[#EC4899] border border-pink-500/20">
                                Active Account
                            </span>
                        </div>
                    </div>

                    <!-- Sign Out with Confirmation Modal Button -->
                    <button type="button"
                            @click="$store.recurly.openLogoutModal()"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl border border-rose-200 dark:border-rose-500/20 bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-500/20 text-xs font-bold transition shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Sign Out (Confirmation)</span>
                    </button>
                </div>

                <div class="pt-4 border-t border-slate-200 dark:border-[#23253F] flex items-center justify-between text-xs font-semibold text-slate-600 dark:text-slate-300">
                    <span>Manage password and email credentials</span>
                    <a href="{{ route('profile.edit') }}" class="text-[#EC4899] hover:underline font-bold flex items-center gap-1">
                        <span>Edit Profile</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Renewal Alert Notifications & Appearance -->
            <div class="p-6 sm:p-7 rounded-3xl bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] shadow-xl transition-colors duration-200">
                <div class="mb-4">
                    <h3 class="text-base font-black text-slate-900 dark:text-white tracking-tight">Alerts & Notifications</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Customize when you want to be alerted about upcoming charges</p>
                </div>

                <div class="space-y-4 divide-y divide-slate-200 dark:divide-[#23253F]">
                    <div class="flex items-center justify-between pt-2">
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 dark:text-white">Push Notifications</h4>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Alerts sent 3 days before any plan renewal date</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="pushAlerts" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-300 dark:bg-[#262842] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#EC4899]"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between pt-4">
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 dark:text-white">Monthly Email Digest</h4>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Receive an end-of-month breakdown and budget summary</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="emailDigest" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-300 dark:bg-[#262842] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#EC4899]"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between gap-4 pt-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="text-xs font-bold text-slate-900 dark:text-white">Themes Mode</h4>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5"
                               x-text="$store.recurly.isDarkMode ? 'Dark mode active — toggle off to switch to light mode' : 'Light mode active — toggle on to switch to dark mode'"></p>
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <label class="relative inline-flex items-center cursor-pointer" title="Toggle between Light Mode and Dark Mode">
                                <input type="checkbox"
                                       role="switch"
                                       :aria-checked="$store.recurly.isDarkMode ? 'true' : 'false'"
                                       aria-label="Toggle Dark Mode"
                                       :checked="$store.recurly.isDarkMode"
                                       @change="$store.recurly.setTheme($event.target.checked ? 'dark' : 'light')"
                                       class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-300 dark:bg-[#262842] peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-pink-500/40 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#EC4899]"></div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>


        </div>

    </div>
</x-app-layout>
