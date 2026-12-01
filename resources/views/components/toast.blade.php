<!-- Toast Notification (Dark Theme) -->
<div x-cloak
     x-data
     x-show="$store.recurly.toastVisible"
     x-transition:enter="transform ease-out duration-300 transition"
     x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
     x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed bottom-6 right-6 z-50 max-w-sm w-full bg-white/95 dark:bg-[#16172A]/95 backdrop-blur-xl rounded-2xl p-4 shadow-2xl border border-slate-200 dark:border-[#2B2E4E] flex items-center gap-3 text-slate-900 dark:text-white">
    
    <div :class="$store.recurly.toastType === 'success' ? 'bg-[#EC4899]/15 text-[#EC4899] border border-[#EC4899]/30' : 'bg-rose-500/15 text-rose-500 dark:text-rose-400 border border-rose-500/30'"
         class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0">
        <template x-if="$store.recurly.toastType === 'success'">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
        </template>
        <template x-if="$store.recurly.toastType !== 'success'">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </template>
    </div>

    <div class="flex-1">
        <p class="text-xs font-bold text-slate-900 dark:text-white" x-text="$store.recurly.toastType === 'success' ? 'Success' : 'Notice'"></p>
        <p class="text-xs text-slate-600 dark:text-slate-300 font-medium" x-text="$store.recurly.toastMessage"></p>
    </div>

    <button @click="$store.recurly.toastVisible = false" class="text-slate-400 hover:text-slate-700 dark:hover:text-white p-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>
