@php $username = $mode === 'username'; @endphp
<x-guest-layout title="استرجاع الحساب">
    <h1>استرجاع الحساب</h1>
    <nav aria-label="ماذا نسيت؟" class="mt-5 grid grid-cols-2 gap-3">
        <a href="{{ route('password.request') }}" class="{{ $username ? 'btn' : 'btn-primary' }}" @if(!$username) aria-current="page" @endif>نسيت كلمة السر</a>
        <a href="{{ route('password.request', ['type' => 'username']) }}" class="{{ $username ? 'btn-primary' : 'btn' }}" @if($username) aria-current="page" @endif>نسيت اسم المستخدم</a>
    </nav>
    <p class="mt-5 text-muted">{{ $username ? 'اكتب بريدك الإلكتروني ونرسل إليك اسم المستخدم.' : 'اكتب بريدك الإلكتروني ونرسل إليك رابطًا لتعيين كلمة سر جديدة.' }}</p>

    @if (session('status'))
        <div role="status" class="mt-5 rounded-xl border border-brand-line bg-brand-soft px-4 py-3 font-bold text-brand">{{ session('status') }}</div>
        @if (app()->isLocal() && config('mail.default') === 'log')
            <p class="mt-2 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">وضع التجربة: خدمة البريد غير مفعّلة بعد، والرسالة محفوظة في الملف <span dir="ltr">storage/logs/laravel.log</span></p>
        @endif
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-5 space-y-5">
        @csrf
        <input type="hidden" name="type" value="{{ $mode }}">
        <x-field name="email" label="البريد الإلكتروني" type="email" dir="ltr" class="text-right" required autofocus autocomplete="email" />
        <button class="btn-primary w-full text-base">{{ $username ? 'أرسل اسم المستخدم' : 'أرسل رابط الاسترجاع' }}</button>
    </form>
    <p class="mt-6 text-center text-muted">تذكرت بياناتك؟ <a href="{{ route('login') }}" class="text-link">تسجيل الدخول</a></p>
</x-guest-layout>
