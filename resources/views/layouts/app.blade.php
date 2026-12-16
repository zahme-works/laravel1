<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My App') | {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">

    @include('partials.navbar')
    
    <main class="max-w-screen-xl mx-auto p-4">
        @yield('content')
    </main>

    <footer class="text-center text-sm text-gray-500 p-4">
        &copy; {{ date('Y') }} {{ config('app.name') }}
    </footer>

</body>
</html>
