<x-app-layout title="إضافة منتج">
    <div class="wrap max-w-3xl py-6 sm:py-8">
        <x-page-title title="إضافة منتج" text="تراجع الإدارة المنتج أولًا، ثم يظهر للناس بعد الموافقة." />
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="card-pad grid gap-5 sm:grid-cols-2" x-data="{ type: @js(old('sale_type', 'fixed')) }">
            @csrf
            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800 sm:col-span-2">راجع الحقول المشار إليها، واختر الصور مرة أخرى.</div>
            @endif
            <div class="sm:col-span-2"><x-field name="title" label="اسم المنتج" required maxlength="255" /></div>
            <div class="sm:col-span-2">
                <label for="description" class="label">الوصف</label>
                <textarea id="description" name="description" rows="5" required class="input">{{ old('description') }}</textarea>
                @error('description')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="category_id" class="label">الفئة</label>
                <select id="category_id" name="category_id" class="input" required>
                    <option value="">اختر الفئة</option>
                    @foreach ($categories as $cat)<option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name_ar }}</option>@endforeach
                </select>
                @error('category_id')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="condition" class="label">الحالة</label>
                <select id="condition" name="condition" class="input" required>
                    @foreach (\App\Models\Product::CONDITIONS as $key => $label)<option value="{{ $key }}" @selected(old('condition', 'used_good') === $key)>{{ $label }}</option>@endforeach
                </select>
            </div>
            <div>
                <label for="sale_type" class="label">نوع البيع</label>
                <select id="sale_type" name="sale_type" x-model="type" class="input" required><option value="fixed">سعر ثابت</option><option value="auction">مزاد</option></select>
            </div>
            <div>
                <label for="price" class="label" x-text="type === 'auction' ? 'سعر البداية (₪)' : 'السعر (₪)'">السعر (₪)</label>
                <input id="price" type="number" name="price" step="0.01" min="0" max="9999999" value="{{ old('price') }}" class="input" required>
                @error('price')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div x-show="type === 'auction'" x-cloak><x-field name="min_increment" label="أقل زيادة (₪)" type="number" min="1" step="0.01" value="10" /></div>
            <div x-show="type === 'auction'" x-cloak><x-field name="auction_days" label="مدة المزاد بالأيام" type="number" min="1" max="30" value="3" hint="تبدأ المدة عند موافقة الإدارة" /></div>
            <div>
                <label for="city" class="label">المدينة</label>
                <select id="city" name="city" class="input" required>@foreach (\App\Support\Cities::ALL as $key => $city)<option value="{{ $key }}" @selected(old('city') === $key)>{{ $city }}</option>@endforeach</select>
                @error('city')<p class="error">{{ $message }}</p>@enderror
            </div>
            <x-field name="location" label="الحي أو أقرب معلم" required maxlength="150" />
            <x-field name="contact_phone" label="رقم التواصل" type="tel" dir="ltr" class="text-right" :value="auth()->user()->phone" placeholder="05xxxxxxxx" />
            <div>
                <label for="images" class="label">صور المنتج</label>
                <input id="images" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required class="input p-2">
                <p class="hint">من صورة إلى 8 صور، كل صورة حتى 2 ميجابايت. الأولى هي الرئيسية.</p>
                @foreach (['images', 'images.*'] as $key)@foreach ($errors->get($key) as $messages)@foreach ((array) $messages as $message)<p class="error">{{ $message }}</p>@endforeach @endforeach @endforeach
            </div>
            <button class="btn-primary text-base sm:col-span-2">إرسال المنتج للمراجعة</button>
        </form>
    </div>
</x-app-layout>
