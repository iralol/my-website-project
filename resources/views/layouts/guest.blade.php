<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Persistent dark mode -->
    <script>
        if (
            localStorage.getItem('theme') === 'dark' ||
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-[#ff416c] to-[#ff4b2b] dark:from-gray-900 dark:to-gray-800 transition-all duration-500">

    <!-- Theme Toggle -->
    <button onclick="toggleTheme()"
            class="absolute top-5 right-5 p-2 rounded-full bg-white/20 dark:bg-gray-700/50 text-white hover:bg-white/30 dark:hover:bg-gray-600 transition backdrop-blur-sm shadow-md">
        🌓
    </button>

    <!-- Main container -->
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

        <!-- Logo -->
        <div class="text-center transform hover:scale-105 transition">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-white dark:text-gray-300 drop-shadow-md" />
            </a>
            <h1 class="mt-3 text-2xl font-bold text-white dark:text-gray-200 tracking-wide">
                Welcome to {{ config('app.name', 'Laravel') }}
            </h1>
        </div>

        <!-- Login Card -->
        <div class="w-full sm:max-w-md mt-8 px-8 py-6 
                    bg-white/95 dark:bg-gray-800/95 backdrop-blur-md 
                    shadow-2xl rounded-2xl transform transition hover:-translate-y-1 hover:shadow-[#ff4b2b]/30">

            {{ $slot }}

        </div>

        <!-- Footer -->
        <p class="text-sm text-white/80 dark:text-gray-400 mt-6">
            © {{ date('Y') }} {{ config('app.name', 'Laravel') }} — All rights reserved.
        </p>
    </div>

    <!-- Dark Mode Script -->
    <script>
        function toggleTheme() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }
    </script>

</body>
</html>
