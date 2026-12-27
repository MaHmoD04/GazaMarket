<x-admin title="الإعلانات" text="اختر مكان كل إعلان في الموقع.">
    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]">
        <form method="POST" action="{{ route('admin.ads.store') }}" enctype="multipart/form-data" class="card-pad grid gap-5 sm:grid-cols-2">
            @csrf
            <h2 class="sm:col-span-2">إعلان جديد</h2>
            <div class="sm:col-span-2"><x-field name="title" label="نص الإعلان" required minlength="3" maxlength="100" /></div>
            <div class="sm:col-span-2">
                <label for="placement" class="label">مكان الإعلان</label>
                <select id="placement" name="placement" class="input" required>@foreach (\App\Models\Ad::PLACEMENTS as $key => $label)<option value="{{ $key }}" @selected(old('placement') === $key)>{{ $label }}</option>@endforeach</select>
                @error('placement')<p class="error">{{ $message }}</p>@enderror
            </div>
            <x-field name="image" label="صورة الإعلان" type="file" accept="image/jpeg,image/png,image/webp" class="p-2" required hint="يفضل أن تكون عريضة، حتى 4 ميجابايت" />
            <x-field name="link" label="رابط أو رقم هاتف (اختياري)" dir="ltr" class="text-right" maxlength="500" />
            <button class="btn-primary sm:col-span-2">نشر الإعلان</button>
        </form>
        <form method="POST" action="{{ route('admin.ads.phone') }}" class="card-pad space-y-5">
            @csrf @method('PUT')
            <h2>رقم التواصل للإعلان</h2>
            <x-field name="ads_phone" label="رقم الجوال" type="tel" dir="ltr" class="text-right" :value="$phone" required hint="يظهر في الشريط أعلى كل صفحات الموقع" />
            <button class="btn-primary w-full">حفظ الرقم</button>
        </form>
    </div>

    <h2 class="mb-3 mt-8">الإعلانات المنشورة ({{ $ads->count() }})</h2>
    @if ($ads->isEmpty())
        <div class="empty">لا توجد إعلانات بعد.</div>
    @else
        <ul class="card rows">
            @foreach ($ads as $ad)
                <li class="flex flex-wrap items-center gap-4 p-4">
                    <img src="{{ asset('storage/'.$ad->image_path) }}" alt="" class="h-16 w-40 rounded-lg border border-line object-cover">
                    <div class="min-w-0 flex-1"><b class="break-words">{{ $ad->title }}</b> @unless($ad->is_active)<span class="badge">متوقف</span>@endunless @if($ad->link)<p dir="ltr" class="truncate text-right text-sm text-muted">{{ $ad->link }}</p>@endif</div>
                    <form method="POST" action="{{ route('admin.ads.update', $ad) }}" class="flex flex-wrap items-center gap-2">
                        @csrf @method('PATCH')
                        <select name="placement" aria-label="مكان الإعلان" class="input w-auto max-w-full">@foreach (\App\Models\Ad::PLACEMENTS as $key => $label)<option value="{{ $key }}" @selected($ad->placement === $key)>{{ $label }}</option>@endforeach</select>
                        <select name="is_active" aria-label="حالة الإعلان" class="input w-auto"><option value="1" @selected($ad->is_active)>ظاهر</option><option value="0" @selected(! $ad->is_active)>متوقف</option></select>
                        <button class="btn">حفظ</button>
                    </form>
                    <form method="POST" action="{{ route('admin.ads.destroy', $ad) }}" data-confirm="حذف الإعلان نهائيًا؟">@csrf @method('DELETE')<button class="btn-danger">حذف</button></form>
                </li>
            @endforeach
        </ul>
    @endif
</x-admin>
