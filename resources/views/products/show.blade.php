@php
    $me = auth()->user();
    $mine = $me && $product->user_id === $me->id;
    $auction = $product->isAuction() ? $product->auction : null;
@endphp
<x-app-layout :title="$product->title">
    <div class="wrap py-6 sm:py-8">

        @unless ($product->isApproved())
            <div class="mb-5 flex flex-wrap items-center gap-3 rounded-xl border border-line bg-white px-4 py-3">
                <span class="badge badge-{{ $product->status }}">{{ \App\Models\Product::STATUSES[$product->status] ?? $product->status }}</span>
                @if ($product->status === 'pending')<span>المنتج غير معروض للناس حتى توافق عليه الإدارة.</span>@endif
                @if ($product->status === 'rejected' && $product->rejection_reason)<span>سبب الرفض: {{ $product->rejection_reason }}</span>@endif
                @if ($product->status !== 'sold' && $me?->hasPermission('approve'))
                    <form method="POST" action="{{ route('admin.products.approve', $product) }}">@csrf<button class="btn-primary">قبول المنتج</button></form>
                    @if ($product->status === 'pending')<x-reject-form :action="route('admin.products.reject', $product)" />@endif
                @endif
            </div>
        @endunless

        <div class="grid items-start gap-6 lg:grid-cols-2">
            <div x-data="{ src: @js($product->images->first()?->url) }">
                <div class="card flex aspect-[4/3] items-center justify-center overflow-hidden bg-gray-50">
                    @if ($product->images->isNotEmpty())
                        <img src="{{ $product->images->first()->url }}" :src="src" alt="{{ $product->title }}" class="h-full w-full object-contain">
                    @else
                        <x-icon name="image" class="h-14 w-14 text-brand" />
                    @endif
                </div>
                @if ($product->images->count() > 1)
                    <div class="mt-3 flex gap-2 overflow-x-auto overflow-y-hidden p-1">
                        @foreach ($product->images as $image)
                            <button type="button" @click="src = @js($image->url)" aria-label="الصورة {{ $loop->iteration }}" class="thumb" :class="src === @js($image->url) && 'ring-2 ring-brand'"><img src="{{ $image->url }}" alt="" class="h-full w-full object-cover"></button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="space-y-5">
                <section class="card-pad">
                    <p class="text-sm font-bold text-brand">{{ $product->category->name_ar ?? '' }}</p>
                    <h1 class="mt-1 break-words">{{ $product->title }}</h1>
                    <p class="mt-3 text-3xl font-extrabold text-brand">{{ number_format($auction?->current_price ?? $product->price, 0) }} ₪ @if ($auction)<span class="text-sm font-medium text-muted">{{ $auction->hasEnded() ? 'السعر النهائي' : 'السعر الحالي' }}</span>@endif</p>
                    <dl class="mt-5 grid grid-cols-[max-content_minmax(0,1fr)] gap-x-6 gap-y-2 border-t border-line pt-4">
                        <dt class="text-muted">الحالة</dt><dd class="font-medium">{{ \App\Models\Product::CONDITIONS[$product->condition] ?? $product->condition }}</dd>
                        <dt class="text-muted">المكان</dt><dd class="break-words font-medium">{{ \App\Support\Cities::name($product->city) }}، {{ $product->location }}</dd>
                        <dt class="text-muted">البائع</dt><dd class="font-medium">{{ $product->user->name }}</dd>
                        <dt class="text-muted">المشاهدات</dt><dd class="font-medium">{{ $product->views_count }}</dd>
                    </dl>
                    <div class="mt-5 flex flex-wrap gap-2">
                        @guest<a href="{{ route('products.join', $product) }}" class="btn-primary flex-1"><x-icon name="phone" class="h-4 w-4" />سجّل الدخول للتواصل مع البائع</a>@endguest
                        @if ($me && $product->contact_phone && ! $mine)
                            @if (session('revealed') === $product->id)<a href="tel:{{ $product->contact_phone }}" class="btn-primary flex-1"><x-icon name="phone" class="h-4 w-4" />اتصل بالبائع <span dir="ltr">{{ $product->contact_phone }}</span></a>
                            @else<form method="POST" action="{{ route('products.contact', $product) }}" class="flex-1">@csrf<button class="btn-primary w-full"><x-icon name="phone" class="h-4 w-4" />أظهر رقم البائع</button></form>@endif
                        @endif
                        @if ($me && $product->canBeDeliveredTo($me))<a href="{{ route('delivery.request', $product) }}" class="btn-accent flex-1"><x-icon name="truck" class="h-4 w-4" />اطلب توصيل</a>@endif
                        @if ($mine || $me?->hasPermission('delete'))
                            <form method="POST" action="{{ route('products.destroy', $product) }}" data-confirm="حذف «{{ $product->title }}» نهائيًا؟ لا يمكن التراجع." class="flex-1">@csrf @method('DELETE')@unless($mine)<input name="reason" required maxlength="300" placeholder="سبب الحذف" aria-label="سبب الحذف" class="input mb-2">@endunless<button class="btn-danger w-full">حذف المنتج</button></form>
                        @endif
                    </div>
                </section>

                @if ($auction)
                    <section class="card-pad border-accent-line">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2>المزاد</h2>
                            @if ($auction->isActive())
                                <span class="flex items-center gap-2 font-bold text-accent-dark"><x-icon name="clock" class="h-4 w-4" /><span data-countdown="{{ $auction->end_time->toIso8601String() }}" class="tabular-nums">{{ $auction->timeRemaining() }}</span></span>
                            @elseif ($auction->hasEnded())<span class="badge">انتهى المزاد</span>
                            @else<span class="badge badge-pending">يبدأ بعد الموافقة</span>@endif
                        </div>
                        <p class="mt-1 text-sm text-muted">أقل زيادة {{ number_format($auction->min_increment, 0) }} ₪ @if ($auction->isActive())، ينتهي {{ $auction->end_time->timezone('Asia/Gaza')->format('Y-m-d H:i') }}@endif</p>
                        @if ($me && $auction->winner_id === $me->id)<p class="mt-3 rounded-lg bg-brand-soft px-3 py-2 font-bold text-brand">مبروك، أنت الفائز. تواصل مع البائع لإتمام الشراء.</p>@endif

                        @guest @if ($auction->isActive())<a href="{{ route('products.join', $product) }}" class="btn-accent mt-4 w-full">سجّل الدخول لتزايد</a>@endif @endguest
                        @if ($me && $auction->isActive() && ! $mine)
                            <form method="POST" action="{{ route('auctions.bid', $auction) }}" class="mt-4 flex gap-2">
                                @csrf
                                <input type="number" name="amount" step="0.01" min="{{ $auction->minimumBid() }}" value="{{ $auction->minimumBid() }}" aria-label="مبلغ المزايدة" required class="input min-w-0">
                                <button class="btn-accent px-6">زايد</button>
                            </form>
                            @if ($myBid)
                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-lg bg-paper px-3 py-2">
                                    <span>مزايدتك: <b>{{ number_format($myBid->amount, 0) }} ₪</b></span>
                                    <form method="POST" action="{{ route('auctions.withdraw', $auction) }}" data-confirm="إلغاء مزايدتك على هذا المنتج؟">@csrf @method('DELETE')<button class="btn-danger">إلغاء مزايدتي</button></form>
                                </div>
                            @endif
                        @endif
                        @if ($mine && $auction->isActive())
                            <form method="POST" action="{{ route('auctions.close-early', $auction) }}" data-confirm="إنهاء المزاد الآن؟" class="mt-4">@csrf<button class="btn-primary w-full">{{ $auction->bids->isEmpty() ? 'إنهاء المزاد' : 'إنهاء المزاد وقبول أعلى مزايدة' }}</button></form>
                        @endif

                        @if ($me && $auction->bids->isNotEmpty())
                            <h3 class="mt-5">أعلى المزايدات</h3>
                            <ol class="rows mt-1">
                                @foreach ($auction->bids->take(5) as $bid)
                                    <li class="flex justify-between gap-3 py-2"><span>{{ $bid->user->name }} <small class="text-muted">{{ $bid->created_at->diffForHumans() }}</small></span><b>{{ number_format($bid->amount, 0) }} ₪</b></li>
                                @endforeach
                            </ol>
                        @endif
                    </section>
                @endif

                <section class="card-pad"><h2>الوصف</h2><p class="mt-2 whitespace-pre-line break-words">{{ $product->description }}</p></section>

                @if ($mine && $product->deliveryOffers->isNotEmpty())
                    <section class="card-pad">
                        <h2>عروض التوصيل</h2>
                        <div class="rows mt-2">@foreach ($product->deliveryOffers as $offer)@include('delivery.offer-row')@endforeach</div>
                    </section>
                @endif

                @if ($me?->isDelivery() && $me->deliveryProvider?->is_verified && $product->isApproved())
                    <form method="POST" action="{{ route('delivery.offers.store', $product) }}" class="card-pad grid gap-4 sm:grid-cols-2">
                        @csrf
                        <h2 class="sm:col-span-2">قدّم عرض توصيل للبائع</h2>
                        <x-field name="price" label="سعر التوصيل (₪)" type="number" min="1" step="0.5" required />
                        <x-field name="estimated_days" label="عدد الأيام" type="number" min="1" max="30" />
                        <div class="sm:col-span-2"><x-field name="notes" label="ملاحظات" maxlength="500" /></div>
                        <button class="btn-primary sm:col-span-2">إرسال العرض</button>
                    </form>
                @endif
            </div>
        </div>
        <x-ads placement="product_page" class="mt-8" />
    </div>
</x-app-layout>
