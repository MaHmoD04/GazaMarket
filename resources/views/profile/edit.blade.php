<x-app-layout title="الملف الشخصي">
    <div class="wrap max-w-3xl space-y-6 py-6 sm:py-8">
        <h1>الملف الشخصي</h1>
        @if (session('status'))<div role="status" class="rounded-xl border border-brand-line bg-brand-soft px-4 py-3 font-bold text-brand">{{ session('status') === 'password-updated' ? 'تم تغيير كلمة السر.' : 'تم حفظ بياناتك.' }}</div>@endif

        <form method="POST" action="{{ route('profile.update') }}" class="card-pad grid gap-5 sm:grid-cols-2">
            @csrf @method('PATCH')
            <h2 class="sm:col-span-2">بيانات الحساب</h2>
            <x-field name="name" label="الاسم" :value="$user->name" required autocomplete="name" />
            <x-field name="username" label="اسم المستخدم" dir="ltr" class="text-right" :value="$user->username" required autocomplete="username" />
            <x-field name="email" label="البريد الإلكتروني" type="email" dir="ltr" class="text-right" :value="$user->email" required autocomplete="email" />
            <x-field name="phone" label="رقم الجوال" type="tel" dir="ltr" class="text-right" :value="$user->phone" required autocomplete="tel" />
            <button class="btn-primary sm:col-span-2">حفظ البيانات</button>
        </form>

        <form method="POST" action="{{ route('password.update') }}" class="card-pad space-y-5">
            @csrf @method('PUT')
            <h2>تغيير كلمة السر</h2>
            <x-field bag="updatePassword" name="current_password" label="كلمة السر الحالية" type="password" required autocomplete="current-password" />
            <x-field bag="updatePassword" name="password" label="كلمة السر الجديدة" type="password" required autocomplete="new-password" />
            <x-field bag="updatePassword" name="password_confirmation" label="تأكيد كلمة السر الجديدة" type="password" required autocomplete="new-password" />
            <button class="btn-primary w-full">تغيير كلمة السر</button>
        </form>

        @unless ($user->isOwner())
            <form method="POST" action="{{ route('profile.destroy') }}" data-confirm="حذف حسابك وكل منتجاتك نهائيًا؟ لا يمكن التراجع." class="card-pad space-y-5 border-red-200">
                @csrf @method('DELETE')
                <h2>حذف الحساب</h2>
                <p class="text-muted">يُحذف الحساب مع منتجاتك ومزايداتك نهائيًا.</p>
                <x-field bag="userDeletion" name="password" label="كلمة السر للتأكيد" type="password" required autocomplete="current-password" />
                <button class="btn-danger w-full">حذف حسابي</button>
            </form>
        @endunless
    </div>
</x-app-layout>
