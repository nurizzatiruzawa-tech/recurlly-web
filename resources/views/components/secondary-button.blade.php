<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-slate-100 dark:bg-[#1E2036] border border-slate-200 dark:border-[#2B2E4E] rounded-2xl font-bold text-xs text-slate-700 dark:text-slate-200 uppercase tracking-wider shadow-sm hover:bg-slate-200 dark:hover:bg-[#262844] focus:outline-none focus:ring-2 focus:ring-pink-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
