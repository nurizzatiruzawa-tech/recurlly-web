<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-gradient-to-r from-[#EC4899] to-[#D92687] hover:opacity-95 border border-transparent rounded-2xl font-black text-xs text-white uppercase tracking-wider transition ease-in-out duration-150 shadow-lg shadow-pink-500/25 active:scale-95 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-[#0B0C16]']) }}>
    {{ $slot }}
</button>
