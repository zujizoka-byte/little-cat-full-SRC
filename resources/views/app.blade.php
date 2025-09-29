<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title inertia>{{ config('app.name', 'Math Quiz App') }}</title>

        @if (!request()->routeIs('admin.*'))
            <!-- Courseplus CSS -->
            <link rel="stylesheet" href="/courseplus/assets/css/icons.css">
            <link rel="stylesheet" href="/courseplus/assets/css/uikit.css">
            <link rel="stylesheet" href="/courseplus/assets/css/style.css">
            <!-- Tailwind for Courseplus compatibility -->
            <link href="https://unpkg.com/tailwindcss@4.1.13/dist/tailwind.min.css" rel="stylesheet">
            <!-- Ionicons (module/nomodule) -->
            <script type="module" src="https://unpkg.com/ionicons@5.2.3/dist/ionicons/ionicons.esm.js"></script>
            <script nomodule src="https://unpkg.com/ionicons@5.2.3/dist/ionicons/ionicons.js"></script>
            <!-- Scripts -->
        @endif

        @routes
        @vite(['resources/js/app.js'])
    </head>
    <body>
        @inertia
        @if (!request()->routeIs('admin.*'))
            <!-- jQuery (required for Courseplus JS) -->
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <!-- Courseplus JS -->
            <script src="/courseplus/assets/js/uikit.js"></script>
            <script src="/courseplus/assets/js/tippy.all.min.js"></script>
            <script src="/courseplus/assets/js/simplebar.js"></script>
            <script src="/courseplus/assets/js/bootstrap-select.min.js"></script>
            <script src="/courseplus/assets/js/custom.js"></script>
        @endif
    </body>
</html>
