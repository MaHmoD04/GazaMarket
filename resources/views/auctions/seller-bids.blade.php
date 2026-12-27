<x-app-layout title="المزايدات على منتجاتي">
    <div class="wrap max-w-5xl py-6 sm:py-8">
        <x-flash />
        <x-page-title title="المزايدات على منتجاتي" />
        @if ($bids->isEmpty())
            <div class="empty">لا توجد مزايدات على منتجاتك بعد.</div>
        @else
            <ul class="card rows">
                @foreach ($bids as $bid)
                    <li class="flex flex-wrap items-center justify-between gap-3 p-4">
                        <div class="min-w-0"><b class="break-words">{{ $bid->auction->product->title }}</b><p class="text-muted">{{ $bid->user->name }} زايد بـ <b class="text-brand">{{ number_format($bid->amount, 0) }} ₪</b> {{ $bid->created_at->diffForHumans() }}</p></div>
                        <a href="{{ route('products.show', $bid->auction->product) }}" class="btn">عرض المنتج</a>
                    </li>
                @endforeach
            </ul>
        @endif
        {{ $bids->links() }}
    </div>
</x-app-layout>
