<nav x-data="{ mobileMenuOpen: false }" class="bg-white/85 dark:bg-[#0E0F1D]/80 backdrop-blur-xl border-b border-slate-200 dark:border-[#202238] sticky top-0 z-40 transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-18">
            
            <!-- Left: Logo & Brand -->
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#EC4899] to-[#D92687] text-white flex items-center justify-center shadow-lg shadow-pink-500/30 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-black tracking-tight text-slate-900 dark:text-white">Recurlly</span>
                        <span class="hidden sm:inline-block ml-1 px-1.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider bg-pink-500/10 text-[#EC4899] rounded-md border border-pink-500/20">Pro</span>
                    </div>
                </a>

                <!-- Desktop Navigation Links (Topbar) -->
                <div class="hidden lg:flex items-center gap-1">
                    <!-- Home -->
                    <a href="{{ route('dashboard') }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-[#EC4899] to-[#D92687] text-white shadow-md shadow-pink-500/30' : 'text-slate-600 dark:text-[#8A8DAB] hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-[#1A1C30]' }}">
                        Home
                    </a>

                    <!-- Explore -->
                    <a href="{{ route('explore') }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('explore') ? 'bg-gradient-to-r from-[#EC4899] to-[#D92687] text-white shadow-md shadow-pink-500/30' : 'text-slate-600 dark:text-[#8A8DAB] hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-[#1A1C30]' }}">
                        Explore
                    </a>

                    <!-- Subscription -->
                    <a href="{{ route('subscriptions.index') }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('subscriptions.*') ? 'bg-gradient-to-r from-[#EC4899] to-[#D92687] text-white shadow-md shadow-pink-500/30' : 'text-slate-600 dark:text-[#8A8DAB] hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-[#1A1C30]' }}">
                        Subscription
                    </a>

                    <!-- Monthly Insight -->
                    <a href="{{ route('insights') }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('insights') ? 'bg-gradient-to-r from-[#EC4899] to-[#D92687] text-white shadow-md shadow-pink-500/30' : 'text-slate-600 dark:text-[#8A8DAB] hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-[#1A1C30]' }}">
                        Monthly Insight
                    </a>

                    <!-- Setting -->
                    <a href="{{ route('settings') }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('settings') ? 'bg-gradient-to-r from-[#EC4899] to-[#D92687] text-white shadow-md shadow-pink-500/30' : 'text-slate-600 dark:text-[#8A8DAB] hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-[#1A1C30]' }}">
                        Setting
                    </a>
                </div>
            </div>

            <!-- Right: Profile Badge & Logout Confirmation Button -->
            <div class="hidden lg:flex items-center pl-2 border-l border-slate-200 dark:border-[#202238] gap-3">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 group">
                    @if(Auth::user()?->avatar_url)
                        <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-9 h-9 rounded-full object-cover border border-[#EC4899]/40 shadow-xs group-hover:scale-105 transition" />
                    @else
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-purple-500 to-indigo-600 border border-white/20 shadow-xs flex items-center justify-center font-black text-xs text-white group-hover:scale-105 transition">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </div>
                    @endif
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200 max-w-[100px] truncate">{{ Auth::user()->name ?? 'Account' }}</span>
                </a>

                <!-- Log Out Button with Confirmation Modal -->
                <button type="button"
                        @click="$store.recurly.openLogoutModal()"
                        title="Sign out of account"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-rose-200 dark:border-rose-500/20 bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-500/20 hover:border-rose-300 dark:hover:border-rose-500/40 text-xs font-bold transition shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Log out</span>
                </button>
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex lg:hidden items-center gap-2">
                <button type="button"
                        @click="$store.recurly.openCreateModal()"
                        class="p-2 rounded-xl bg-gradient-to-r from-[#EC4899] to-[#D92687] text-white shadow-md shadow-pink-500/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </button>

                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="p-2.5 rounded-xl border border-slate-200 dark:border-[#2B2E4D] bg-slate-100 dark:bg-[#161729] text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-[#1E2036] focus:outline-none transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': mobileMenuOpen, 'inline-flex': !mobileMenuOpen }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !mobileMenuOpen, 'inline-flex': mobileMenuOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Menu (Topbar expanded) -->
    <div x-cloak x-show="mobileMenuOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden border-b border-slate-200 dark:border-[#202238] bg-white dark:bg-[#0E0F1D] px-4 pt-2 pb-6 space-y-1.5 shadow-2xl">
        
        <a href="{{ route('dashboard') }}"
           class="flex items-center px-4 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('dashboard') ? 'bg-[#EC4899] text-white' : 'text-slate-600 dark:text-[#8A8DAB] hover:bg-slate-100 dark:hover:bg-[#1A1C30]' }}">
            Home
        </a>
        <a href="{{ route('explore') }}"
           class="flex items-center px-4 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('explore') ? 'bg-[#EC4899] text-white' : 'text-slate-600 dark:text-[#8A8DAB] hover:bg-slate-100 dark:hover:bg-[#1A1C30]' }}">
            Explore
        </a>
        <a href="{{ route('subscriptions.index') }}"
           class="flex items-center px-4 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('subscriptions.*') ? 'bg-[#EC4899] text-white' : 'text-slate-600 dark:text-[#8A8DAB] hover:bg-slate-100 dark:hover:bg-[#1A1C30]' }}">
            Subscription
        </a>
        <a href="{{ route('insights') }}"
           class="flex items-center px-4 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('insights') ? 'bg-[#EC4899] text-white' : 'text-slate-600 dark:text-[#8A8DAB] hover:bg-slate-100 dark:hover:bg-[#1A1C30]' }}">
            Monthly Insight
        </a>
        <a href="{{ route('settings') }}"
           class="flex items-center px-4 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('settings') ? 'bg-[#EC4899] text-white' : 'text-slate-600 dark:text-[#8A8DAB] hover:bg-slate-100 dark:hover:bg-[#1A1C30]' }}">
            Setting
        </a>
        <a href="{{ route('profile.edit') }}"
           class="flex items-center px-4 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('profile.*') ? 'bg-[#EC4899] text-white' : 'text-slate-600 dark:text-[#8A8DAB] hover:bg-slate-100 dark:hover:bg-[#1A1C30]' }}">
            Profile
        </a>

        <!-- Divider and Mobile Logout with confirmation -->
        <div class="pt-3 mt-2 border-t border-slate-200 dark:border-[#202238]">
            <button type="button"
                    @click="mobileMenuOpen = false; $store.recurly.openLogoutModal()"
                    class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-500/20 text-xs font-bold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Log out (Confirmation)</span>
            </button>
        </div>
    </div>
</nav>
