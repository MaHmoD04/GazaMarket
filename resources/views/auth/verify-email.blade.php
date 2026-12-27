<x-guest-layout title="تأكيد البريد">
    <h1>تأكيد البريد الإلكتروني</h1>
    <p class="mt-1 text-muted">افتح الرابط الذي أرسلناه إلى بريدك. إذا لم يصلك فاطلب رابطًا جديدًا.</p>
    @if (session('status') === 'verification-link-sent')<p role="status" class="mt-4 font-bold text-brand">أرسلنا رابطًا جديدًا.</p>@endif
    <form method="POST" action="{{ route('verification.send') }}" class="mt-6">@csrf<button class="btn-primary w-full">إرسال رابط جديد</button></form>
    <form method="POST" action="{{ route('logout') }}" class="mt-3">@csrf<button class="btn w-full">تسجيل الخروج</button></form>
</x-guest-layout>
