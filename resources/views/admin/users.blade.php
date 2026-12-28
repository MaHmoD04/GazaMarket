<x-admin title="المستخدمون" :text="'العدد: '.$users->total()">
    <form class="mb-4 flex gap-2">
        <input type="search" name="q" value="{{ $q }}" placeholder="الاسم أو البريد أو اسم المستخدم" aria-label="بحث" class="input flex-1">
        <button class="btn-primary">بحث</button>
    </form>
    <div class="card overflow-x-auto">
        <table class="w-full text-right text-sm">
            <thead><tr class="bg-brand-soft"><th class="p-3">الاسم</th><th class="p-3">البريد الإلكتروني</th><th class="p-3">النوع</th><th class="p-3">تاريخ التسجيل</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-t border-line">
                        <td class="p-3"><b>{{ $user->name }}</b><br><bdi class="text-muted">{{ $user->username }}</bdi></td>
                        <td class="p-3" dir="ltr">{{ $user->email ?: '—' }}</td>
                        <td class="p-3">{{ $user->isDelivery() ? 'ديليفري' : 'مستخدم' }}@if ($user->google_id) (Google) @endif</td>
                        <td class="p-3">{{ $user->created_at?->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-muted">لا توجد نتائج.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</x-admin>
