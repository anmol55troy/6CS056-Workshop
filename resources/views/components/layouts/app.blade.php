<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        // Database values must be escaped before being placed in HTML strings.
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
            })[character]);
        }
    </script>
</head>
<body>
    <div class="flex min-h-screen flex-col bg-gray-50">
        <x-navbar />

        <main class="mx-auto w-full max-w-6xl flex-1 px-6 py-6 md:px-8 md:py-8 lg:px-10 lg:py-10">
            <x-alert />

            @yield('content')
        </main>

        <x-footer />
    </div>
</body>
</html>
