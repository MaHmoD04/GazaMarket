<x-guest-layout title="تسجيل الدخول">
    <h1>تسجيل الدخول</h1>
    <p class="mt-1 text-muted">ادخل إلى حسابك لتتصفح المنتجات والمزادات.</p>

    @if (session('status'))<div role="status" class="mt-5 rounded-xl border border-brand-line bg-brand-soft px-4 py-3 font-bold text-brand">{{ session('status') }}</div>@endif

    <x-google-button />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf
        <x-field name="login" label="اسم المستخدم أو البريد الإلكتروني" dir="ltr" class="text-right" required autofocus autocomplete="username" />
        <x-field name="password" label="كلمة السر" type="password" required autocomplete="current-password" />
        <label class="flex w-fit cursor-pointer items-center gap-2 text-sm font-medium"><input type="checkbox" name="remember" class="check">تذكرني على هذا الجهاز</label>
        <button class="btn-primary w-full text-base">دخول</button>
    </form>

    <div class="mt-4 flex flex-wrap justify-between gap-2 text-sm">
        <a href="{{ route('password.request') }}" class="text-link">نسيت كلمة السر؟</a>
        <a href="{{ route('password.request', ['type' => 'username']) }}" class="text-link">نسيت اسم المستخدم؟</a>
    </div>

    <div class="mt-8 grid gap-3 border-t border-line pt-6 sm:grid-cols-2">
        <a href="{{ route('register') }}" class="btn min-h-[52px]"><x-icon name="user" />إنشاء حساب جديد</a>
        <a href="{{ route('register.delivery') }}" class="btn min-h-[52px]"><x-icon name="truck" />سجّل كديليفري</a>
    </div>
</x-guest-layout>
