<x-app-layout title="عروضي">
    <div class="wrap max-w-5xl py-6 sm:py-8">
        <x-flash />
        <x-page-title title="عروضي للبائعين" text="العروض التي قدّمتها من صفحات المنتجات." />
        @if ($offers->isEmpty())
            <div class="empty">لم تقدّم عروضًا بعد. <a href="{{ route('products.index') }}" class="text-link">تصفح المنتجات</a></div>
        @else
            <ul class="card rows">
                @foreach ($offers as $offer)
                    <li class="flex flex-wrap items-center gap-4 p-4">
                        <span class="thumb"><x-product-image :product="$offer->product" /></span>
                        <div class="min-w-0 flex-1">
                            <b class="break-words">{{ $offer->product->title }}</b>
                            <p class="text-muted">{{ number_format($offer->price, 0) }} ₪ @if($offer->estimated_days)، خلال {{ $offer->estimated_days }} يوم @endif، {{ \App\Support\Cities::name($offer->product->city) }}</p>
                        </div>
                        <span class="badge badge-{{ $offer->status }}">{{ ['accepted' => 'مقبول', 'rejected' => 'مرفوض'][$offer->status] ?? 'بانتظار البائع' }}</span>
                        @if ($offer->product->isApproved())<a href="{{ route('products.show', $offer->product) }}" class="btn">عرض المنتج</a>@endif
                    </li>
                @endforeach
            </ul>
        @endif
        {{ $offers->links() }}
    </div>
</x-app-layout>
