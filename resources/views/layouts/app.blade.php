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

        <title>{{ config('app.name', 'Recurlly') }} - Subscription Tracker</title>

        <!-- Plus Jakarta Sans Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body x-data class="font-sans antialiased bg-[#F5F7FB] dark:bg-[#0B0C16] text-slate-900 dark:text-white min-h-screen flex flex-col selection:bg-[#EC4899] selection:text-white relative overflow-x-hidden transition-colors duration-200">
        
        <!-- Ambient Radial Glows -->
        <div class="fixed top-0 left-1/2 -translate-x-1/2 w-[1200px] h-[500px] bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-pink-200/45 via-purple-200/25 to-transparent dark:from-purple-900/25 dark:via-pink-900/15 dark:to-transparent blur-3xl pointer-events-none -z-10"></div>
        <div class="fixed top-1/4 -right-40 w-[600px] h-[600px] bg-purple-200/30 dark:bg-purple-950/25 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="fixed bottom-10 -left-40 w-[600px] h-[600px] bg-pink-200/30 dark:bg-pink-950/20 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <!-- Topbar Navigation -->
        @include('layouts.navigation')

        <!-- Page Content -->
        <main class="flex-1 relative z-10">
            {{ $slot }}
        </main>

        <!-- Global Modals & Notifications -->
        @include('components.subscription-modal')
        @include('components.delete-confirm-modal')
        @include('components.logout-confirm-modal')
        @include('components.toast')
    </body>
</html>
