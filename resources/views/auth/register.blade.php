<x-guest-layout title="إنشاء حساب" width="max-w-2xl">
    <h1>إنشاء حساب جديد</h1>
    <p class="mt-1 text-muted">حساب واحد للبيع والشراء والمزايدة.</p>
    <nav aria-label="نوع الحساب" class="mt-6 grid grid-cols-2 gap-3">
        <span aria-current="page" class="btn-primary min-h-[52px] cursor-default"><x-icon name="bag" />بائع أو مشترٍ</span>
        <a href="{{ route('register.delivery') }}" class="btn min-h-[52px]"><x-icon name="truck" />ديليفري</a>
    </nav>
    <x-google-button />
    <form method="POST" action="{{ route('register') }}" class="mt-6 grid gap-5 sm:grid-cols-2">
        @csrf
        @include('auth.account-fields')
        <button class="btn-primary text-base sm:col-span-2">إنشاء الحساب</button>
    </form>
    <p class="mt-6 text-center text-muted">عندك حساب؟ <a href="{{ route('login') }}" class="text-link">تسجيل الدخول</a></p>
</x-guest-layout>
