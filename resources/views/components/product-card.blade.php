@props(['product', 'auction' => null])
<a href="{{ route('products.show', $product) }}" class="card group flex flex-col overflow-hidden transition-colors hover:border-brand">
    <div class="relative aspect-[4/3] overflow-hidden border-b border-line bg-gray-100">
        <x-product-image :product="$product" />
        <span class="badge absolute right-2 top-2 border border-line bg-white">{{ $product->condition === 'new' ? 'جديد' : 'مستعمل' }}</span>
        @if ($product->isAuction())<span class="badge absolute left-2 top-2 bg-accent text-white">مزاد</span>@endif
    </div>
    <div class="flex flex-1 flex-col p-3 sm:p-4">
        <h3 class="line-clamp-2 break-words group-hover:text-brand">{{ $product->title }}</h3>
        <p class="mt-1 flex items-center gap-1 truncate text-sm text-muted"><x-icon name="pin" class="h-4 w-4" />{{ \App\Support\Cities::name($product->city) }}، {{ $product->location }}</p>
        <div class="mt-auto pt-3">
            @if ($auction)
                <span class="text-sm text-muted">السعر الحالي</span>
            @endif
            <p class="text-lg font-extrabold text-brand sm:text-xl">{{ number_format($auction?->current_price ?? $product->price, 0) }} ₪</p>
        </div>
    </div>
    @if ($auction)
        <div class="flex items-center justify-between gap-2 border-t border-accent-line bg-accent-soft px-3 py-2 text-sm font-bold text-accent-dark sm:px-4">
            <x-icon name="clock" class="h-4 w-4" /><span data-countdown="{{ $auction->end_time->toIso8601String() }}" class="tabular-nums">...</span>
        </div>
    @endif
</a>
