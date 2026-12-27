<x-app-layout title="طلب توصيل">
    <div class="wrap max-w-5xl py-6 sm:py-8">
        <x-flash />
        <x-page-title title="اختر الديليفري" :text="'لتوصيل: '.$product->title" />
        @if ($providers->isEmpty())
            <div class="empty">لا يوجد ديليفري متاح الآن. جرّب لاحقًا أو <a href="{{ route('products.show', $product) }}" class="text-link">تواصل مع البائع</a>.</div>
        @else
            <form method="POST" action="{{ route('delivery.request.store', $product) }}" class="grid items-start gap-6 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)]">
                @csrf
                <fieldset>
                    <legend class="label">الديليفري الموجودون ({{ $providers->count() }})</legend>
                    <div class="grid gap-3">
                        @foreach ($providers as $provider)
                            @php $covers = in_array($product->city, $provider->areas(), true); @endphp
                            <label class="card flex cursor-pointer items-start gap-3 p-4 has-[:checked]:border-brand has-[:checked]:bg-brand-soft">
                                <input type="radio" name="delivery_provider_id" value="{{ $provider->id }}" required class="mt-1 h-5 w-5 border-[#A9B5AC] text-brand focus:ring-brand" @checked(old('delivery_provider_id') == $provider->id)>
                                <span class="min-w-0 flex-1">
                                    <span class="flex justify-between gap-3"><b>{{ $provider->user->name }}</b><b class="whitespace-nowrap text-brand">{{ $provider->delivery_price ? number_format($provider->delivery_price, 0).' ₪' : 'السعر بالاتفاق' }}</b></span>
                                    <span class="block text-sm text-muted">{{ $provider->vehicle_type }} @if($provider->total_ratings)، تقييم {{ $provider->average_rating }} من 5 @endif</span>
                                    <span class="block text-sm text-muted">يعمل في: {{ implode('، ', array_map([\App\Support\Cities::class, 'name'], $provider->areas())) ?: 'غير محدد' }}</span>
                                    @if ($covers)<span class="badge badge-approved mt-1">يغطي منطقة المنتج</span>@endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('delivery_provider_id')<p class="error">{{ $message }}</p>@enderror
                </fieldset>
                <div class="card-pad space-y-5">
                    <h2>بيانات التسليم</h2>
                    <x-field name="phone" label="رقم جوالك" type="tel" dir="ltr" class="text-right" :value="auth()->user()->phone" required />
                    <x-field name="address" label="العنوان" required minlength="5" maxlength="300" placeholder="المدينة والحي وأقرب معلم" />
                    <x-field name="note" label="ملاحظة (اختياري)" maxlength="500" />
                    <button class="btn-primary w-full text-base">إرسال الطلب</button>
                    <p class="hint">اتفق مع البائع على الشراء أولًا. رقمك يظهر للديليفري بعد أن يقبل الطلب.</p>
                </div>
            </form>
        @endif
    </div>
</x-app-layout>
