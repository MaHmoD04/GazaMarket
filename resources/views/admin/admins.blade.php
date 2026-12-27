<x-admin title="فريق الأدمن" text="كل أدمن يرى في اللوحة الأقسام التي تسمح له بها فقط.">
    <ul class="card rows mb-8">
        @foreach ($admins as $admin)
            <li class="p-4" x-data="{ open: false }">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="min-w-0"><b>{{ $admin->name }}</b> <span dir="ltr" class="text-sm text-muted">{{ '@'.$admin->username }}</span><p class="text-sm text-muted">{{ $admin->isOwner() ? 'كل الصلاحيات' : (\App\Support\Permissions::labels($admin->permissions ?? []) ?: 'بلا صلاحيات') }}</p></div>
                    @if ($admin->isOwner())
                        <span class="badge badge-approved">الأدمن الأساسي</span>
                    @else
                        <div class="flex gap-2">
                            <button type="button" class="btn" @click="open = !open" :aria-expanded="open">تعديل الصلاحيات</button>
                            <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}" data-confirm="إزالة {{ $admin->name }} من الإدارة؟ يبقى حسابه مستخدمًا عاديًا.">@csrf @method('DELETE')<button class="btn-danger">إزالة</button></form>
                        </div>
                    @endif
                </div>
                @unless ($admin->isOwner())
                    <form x-show="open" x-cloak method="POST" action="{{ route('admin.admins.update', $admin) }}" class="mt-4 space-y-4 border-t border-line pt-4">@csrf @method('PUT')<x-permission-checks :checked="$admin->permissions ?? []" /><button class="btn-primary">حفظ الصلاحيات</button></form>
                @endunless
            </li>
        @endforeach
    </ul>

    <div class="grid items-start gap-6 xl:grid-cols-2">
        <form method="POST" action="{{ route('admin.admins.promote') }}" class="card-pad space-y-5">
            @csrf
            <h2>ترقية مستخدم مسجّل</h2>
            <x-field name="login" label="اسم المستخدم أو البريد" dir="ltr" class="text-right" required autocomplete="off" />
            <x-permission-checks />
            @error('permissions')<p class="error">{{ $message }}</p>@enderror
            <button class="btn-primary w-full">إضافة إلى الفريق</button>
        </form>
        <form method="POST" action="{{ route('admin.admins.store') }}" class="card-pad space-y-5">
            @csrf
            <h2>إنشاء حساب أدمن جديد</h2>
            <x-field bag="create" name="name" label="الاسم" required autocomplete="off" />
            <x-field bag="create" name="username" label="اسم المستخدم" dir="ltr" class="text-right" required autocomplete="off" />
            <x-field bag="create" name="email" label="البريد الإلكتروني" type="email" dir="ltr" class="text-right" required autocomplete="off" />
            <x-field bag="create" name="phone" label="رقم الجوال" type="tel" dir="ltr" class="text-right" placeholder="05xxxxxxxx" required autocomplete="off" />
            <x-field bag="create" name="password" label="كلمة السر" type="password" required autocomplete="new-password" />
            <x-field bag="create" name="password_confirmation" label="تأكيد كلمة السر" type="password" required autocomplete="new-password" />
            <x-permission-checks />
            @error('permissions', 'create')<p class="error">{{ $message }}</p>@enderror
            <button class="btn-primary w-full">إنشاء الحساب</button>
        </form>
    </div>
</x-admin>
