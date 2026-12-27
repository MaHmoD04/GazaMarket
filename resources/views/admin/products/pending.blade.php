<x-admin title="طلبات المنتجات" :text="'بانتظار الموافقة: '.$products->total()">
    @if ($products->isEmpty())
        <div class="empty">لا توجد منتجات تنتظر الموافقة.</div>
    @else
        <ul class="space-y-4">
            @foreach ($products as $product)
                <li class="card-pad flex flex-wrap gap-4 sm:flex-nowrap">
                    <a href="{{ route('products.show', $product) }}" class="thumb sm:h-28 sm:w-28"><x-product-image :product="$product" /></a>
                    <div class="min-w-0 flex-1">
                        <h3 class="break-words text-lg">{{ $product->title }} @if($product->isAuction())<span class="badge bg-accent-soft text-accent-dark">مزاد</span>@endif</h3>
                        <p class="text-sm text-muted">{{ $product->user->name }}، {{ $product->category->name_ar ?? '' }}، {{ \App\Support\Cities::name($product->city) }}، {{ $product->created_at->diffForHumans() }}</p>
                        <p class="font-extrabold text-brand">{{ number_format($product->price, 0) }} ₪</p>
                        <p class="line-clamp-2 break-words text-sm">{{ $product->description }}</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('admin.products.approve', $product) }}">@csrf<button class="btn-primary">قبول وعرض المنتج</button></form>
                            <a href="{{ route('products.show', $product) }}" class="btn">معاينة</a>
                            <x-reject-form :action="route('admin.products.reject', $product)" />
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
    {{ $products->links() }}
</x-admin>
