<x-guest-layout title="كلمة سر جديدة">
    <h1>تعيين كلمة سر جديدة</h1>
    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-field name="email" label="البريد الإلكتروني" type="email" dir="ltr" class="text-right" :value="$request->email" required autocomplete="email" />
        <x-field name="password" label="كلمة السر الجديدة" type="password" required autofocus autocomplete="new-password" hint="8 أحرف على الأقل" />
        <x-field name="password_confirmation" label="تأكيد كلمة السر" type="password" required autocomplete="new-password" />
        <button class="btn-primary w-full text-base">حفظ كلمة السر</button>
    </form>
</x-guest-layout>
