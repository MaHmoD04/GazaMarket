<x-guest-layout title="تأكيد كلمة السر">
    <h1>تأكيد كلمة السر</h1>
    <p class="mt-1 text-muted">اكتب كلمة السر للمتابعة.</p>
    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-5">
        @csrf
        <x-field name="password" label="كلمة السر" type="password" required autocomplete="current-password" />
        <button class="btn-primary w-full text-base">تأكيد</button>
    </form>
</x-guest-layout>
