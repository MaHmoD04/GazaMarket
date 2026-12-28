<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' | ' : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">
    <div class="grid min-h-screen grid-rows-[auto_1fr] lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)] lg:grid-rows-1">
        <aside class="relative overflow-hidden bg-brand text-white">
            <div class="stitch absolute inset-0 opacity-20"></div>
            <div class="relative flex h-full flex-col justify-between gap-10 p-6 sm:p-10 lg:sticky lg:top-0 lg:h-screen lg:p-14">
                <a href="{{ route('home') }}" class="flex w-fit items-center gap-3 text-2xl font-extrabold"><span class="flex h-11 w-11 items-center justify-center rounded-lg bg-white text-brand"><x-icon name="bag" class="h-6 w-6" /></span>سوق غزة</a>
                <div class="hidden max-w-md lg:block">
                    <p class="text-4xl font-extrabold leading-snug">بيع واشترِ من أهل بلدك</p>
                    <ul class="stagger mt-8 space-y-4 text-lg">
                        <li class="flex items-center gap-3"><x-icon name="bag" />منتجات تراجعها الإدارة قبل عرضها</li>
                        <li class="flex items-center gap-3"><x-icon name="clock" />مزادات بعدّاد وقت للمزايدة</li>
                        <li class="flex items-center gap-3"><x-icon name="truck" />ديليفري تختاره أنت حسب السعر والمنطقة</li>
                    </ul>
                </div>
                <a href="{{ route('home') }}" class="w-fit text-sm font-bold text-white underline underline-offset-4">تصفّح المنتجات دون حساب</a>
            </div>
        </aside>
        <main class="flex items-start justify-center px-4 py-8 sm:px-8 lg:items-center lg:py-12">
            <div class="enter w-full {{ $width ?? 'max-w-md' }}">{{ $slot }}</div>
        </main>
    </div>
    <x-flash />
</body>
</html>
