<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="color-scheme" content="light dark">
        <script>
            try {
                var savedScheme = localStorage.getItem('color-scheme');
                var resolvedScheme = (savedScheme === 'light' || savedScheme === 'dark') ? savedScheme : 'dark';
                document.querySelector('meta[name="color-scheme"]').content = resolvedScheme;
                document.documentElement.classList.toggle('dark', resolvedScheme === 'dark');
                document.documentElement.classList.toggle('light', resolvedScheme === 'light');
            } catch (e) {
                document.documentElement.classList.add('dark');
            }
        </script>

        <title>{{ config('app.name', 'Recurlly') }}</title>

        <!-- Plus Jakarta Sans Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 dark:text-white antialiased bg-[#F5F7FB] dark:bg-[#0B0C16] min-h-screen flex flex-col justify-center items-center py-10 px-4 relative overflow-hidden transition-colors duration-200">
        <!-- Ambient Background Glows -->
        <div class="fixed top-1/4 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-pink-200/45 via-purple-200/25 to-transparent dark:from-pink-900/20 dark:via-purple-900/15 dark:to-transparent blur-3xl pointer-events-none -z-10"></div>

        <div class="mb-6 relative z-10">
            <a href="/" class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#EC4899] to-[#D92687] text-white flex items-center justify-center shadow-lg shadow-pink-500/30">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </div>
                <span class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Recurlly</span>
            </a>
        </div>

        <div class="w-full sm:max-w-md p-8 bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] shadow-2xl rounded-[32px] relative z-10 transition-colors duration-200">
            {{ $slot }}
        </div>
    </body>
</html>
