<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $title }}</title>@vite(['resources/css/app.css'])</head>
<body class="flex min-h-screen items-center justify-center p-4"><main class="card-pad max-w-md text-center"><h1>{{ $title }}</h1><p class="mt-2 text-muted">{{ $text }}</p><a href="{{ url('/') }}" class="btn-primary mt-5">العودة إلى الموقع</a></main></body>
</html>
