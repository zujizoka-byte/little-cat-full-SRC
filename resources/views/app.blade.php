<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="app-env" content="{{ config('app.env') }}">
        <title inertia>{{ config('app.name', 'Little Cat') }}</title>
        <link rel="icon" href="{{ asset('favicon.png') }}">

        @if (!request()->routeIs('admin.*'))
            <!-- Tailwind CSS -->
            <link href="https://unpkg.com/tailwindcss@4.1.13/dist/tailwind.min.css" rel="stylesheet">
        @endif

        @routes
        @vite('resources/js/app.js')
    </head>
    <body>
        @inertia

        @if (!app()->environment('local'))
            <!-- Google tag (gtag.js) -->
            <script async src="https://www.googletagmanager.com/gtag/js?id=G-N8W4RMNBT2"></script>
            <script>
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());

                gtag('config', 'G-N8W4RMNBT2');
            </script>
        @endif
    </body>
</html>
