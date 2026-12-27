<x-app-layout title="مزايداتي">
    <div class="wrap max-w-5xl py-6 sm:py-8">
        <x-flash />
        <x-page-title title="مزايداتي" text="يمكنك إلغاء مزايدتك ما دام المزاد مفتوحًا." />
        @if ($auctions->isEmpty())
            <div class="empty">لم تزايد على أي منتج بعد. <a href="{{ route('auctions.index') }}" class="text-link">تصفح المزادات</a></div>
        @else
            <ul class="card rows">
                @foreach ($auctions as $auction)
                    @php $top = (float) $auction->my_bid >= (float) $auction->current_price; @endphp
                    <li class="flex flex-wrap items-center gap-4 p-4">
                        <span class="thumb"><x-product-image :product="$auction->product" /></span>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('products.show', $auction->product) }}" class="break-words font-bold hover:text-brand">{{ $auction->product->title }}</a>
                            <p>مزايدتك {{ number_format($auction->my_bid, 0) }} ₪، والسعر الحالي {{ number_format($auction->current_price, 0) }} ₪</p>
                            @if ($auction->isActive())
                                <p class="text-sm"><span class="badge {{ $top ? 'badge-approved' : 'badge-rejected' }}">{{ $top ? 'أنت الأعلى' : 'سبقك مزايد آخر' }}</span> <span data-countdown="{{ $auction->end_time->toIso8601String() }}" class="font-bold tabular-nums text-accent-dark">...</span></p>
                            @else
                                <span class="badge {{ $auction->winner_id === auth()->id() ? 'badge-approved' : '' }}">{{ $auction->winner_id === auth()->id() ? 'فزت بالمزاد' : 'انتهى المزاد' }}</span>
                            @endif
                        </div>
                        @if ($auction->isActive())
                            <form method="POST" action="{{ route('auctions.withdraw', $auction) }}" data-confirm="إلغاء مزايدتك على «{{ $auction->product->title }}»؟">@csrf @method('DELETE')<button class="btn-danger">إلغاء المزايدة</button></form>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
        {{ $auctions->links() }}
    </div>
</x-app-layout>
