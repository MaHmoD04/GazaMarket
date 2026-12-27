<x-app-layout title="منتجاتي">
    <div class="wrap max-w-5xl py-6 sm:py-8">
        <x-flash />
        <x-page-title title="منتجاتي"><a href="{{ route('products.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" />أضف منتجًا</a></x-page-title>
        @if ($products->isEmpty())
            <div class="empty">لم تضف أي منتج بعد.</div>
        @else
            <ul class="card rows">
                @foreach ($products as $product)
                    <li class="flex flex-wrap items-center gap-4 p-4">
                        <span class="thumb"><x-product-image :product="$product" /></span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2"><a href="{{ route('products.show', $product) }}" class="break-words font-bold hover:text-brand">{{ $product->title }}</a><span class="badge badge-{{ $product->status }}">{{ \App\Models\Product::STATUSES[$product->status] ?? $product->status }}</span></div>
                            <p class="text-muted">{{ number_format($product->auction?->current_price ?? $product->price, 0) }} ₪@if($product->isAuction())، مزاد @endif</p>
                            @if ($product->status === 'rejected' && $product->rejection_reason)<p class="text-sm text-red-700">سبب الرفض: {{ $product->rejection_reason }}</p>@endif
                            @if ($product->auction?->winner)<p class="text-sm font-bold text-brand">الفائز: {{ $product->auction->winner->name }} @if($product->auction->winner->phone)<a href="tel:{{ $product->auction->winner->phone }}" dir="ltr" class="underline">{{ $product->auction->winner->phone }}</a>@endif</p>@endif
                        </div>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" data-confirm="حذف «{{ $product->title }}» نهائيًا؟ لا يمكن التراجع.">@csrf @method('DELETE')<button class="btn-danger">حذف المنتج</button></form>
                    </li>
                @endforeach
            </ul>
        @endif
        {{ $products->links() }}
    </div>
</x-app-layout>
