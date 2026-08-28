<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <noscript>
            <style>
                .reveal {
                    opacity: 1 !important;
                    transform: none !important;
                }
            </style>
        </noscript>
        <script>
          (function() {
            var stored = localStorage.getItem('vueuse-dark');
            var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'true' || (!stored && prefersDark)) {
              document.documentElement.classList.add('dark');
            }
          })();
        </script>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" media="(prefers-color-scheme: light)" content="#f8fafc">
        <meta name="theme-color" media="(prefers-color-scheme: dark)" content="#0a1226">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon-vortinext.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ config('app.name', 'Laravel') }}">
        <meta property="og:description" content="{{ config('app.name', 'Laravel') }} — Web & mobile software development">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta name="twitter:card" content="summary">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        <x-inertia::head>
            <title>{{ config('app.name', 'Laravel') }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
