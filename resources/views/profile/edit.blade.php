<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Profile Settings</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1">
                Manage your account credentials, security password, and personal preferences.
            </p>
        </div>

        @if (session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-500/15 border border-rose-500/30 text-rose-600 dark:text-rose-300 text-xs font-bold flex items-center gap-2.5">
                <svg class="w-4 h-4 text-rose-500 dark:text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="space-y-6">
            <!-- Update Profile Information -->
            <div class="p-6 sm:p-8 bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] rounded-3xl shadow-xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="p-6 sm:p-8 bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] rounded-3xl shadow-xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete User Account -->
            <div class="p-6 sm:p-8 bg-white dark:bg-[#141525] border border-rose-200 dark:border-rose-500/20 rounded-3xl shadow-xl">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
