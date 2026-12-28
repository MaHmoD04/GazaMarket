<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' | ' : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    @include('layouts.navigation')
    <main class="flex-1">{{ $slot }}</main>
    <footer class="mt-10 border-t border-line bg-white">
        <p class="wrap py-6 text-sm text-muted">الدفع والاستلام يتمان مباشرة بين البائع والمشتري. عاين المنتج قبل أن تدفع.</p>
    </footer>
    <x-flash />
</body>
</html>
