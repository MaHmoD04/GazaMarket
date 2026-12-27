<x-guest-layout title="تسجيل ديليفري" width="max-w-2xl">
    <h1>اشتغل معنا ديليفري</h1>
    <p class="mt-1 text-muted">بعد موافقة الإدارة يظهر اسمك وسعرك للمشترين، ويصلك منهم طلبات التوصيل.</p>
    <nav aria-label="نوع الحساب" class="mt-6 grid grid-cols-2 gap-3">
        <a href="{{ route('register') }}" class="btn min-h-[52px]"><x-icon name="bag" />بائع أو مشترٍ</a>
        <span aria-current="page" class="btn-primary min-h-[52px] cursor-default"><x-icon name="truck" />ديليفري</span>
    </nav>
    <form method="POST" action="{{ route('register.delivery') }}" class="mt-6 grid gap-5 sm:grid-cols-2">
        @csrf
        @include('auth.account-fields')
        <h2 class="border-t border-line pt-5 sm:col-span-2">بيانات العمل</h2>
        <x-provider-fields />
        <button class="btn-primary text-base sm:col-span-2">إرسال طلب الانضمام</button>
    </form>
    <p class="mt-6 text-center text-muted">عندك حساب؟ <a href="{{ route('login') }}" class="text-link">تسجيل الدخول</a></p>
</x-guest-layout>
