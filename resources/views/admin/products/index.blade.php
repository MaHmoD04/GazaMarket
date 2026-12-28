<x-admin title="كل المنتجات" :text="'العدد: '.$products->total()">
    <form method="GET" class="card mb-5 flex flex-wrap gap-2 p-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="اسم المنتج" aria-label="بحث" class="input min-w-[160px] flex-1">
        <select name="status" aria-label="الحالة" class="input w-auto"><option value="">كل الحالات</option>@foreach (\App\Models\Product::STATUSES as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach</select>
        <button class="btn-primary">بحث</button>
    </form>
    @if ($products->isEmpty())
        <div class="empty">لا توجد منتجات مطابقة.</div>
    @else
        <ul class="card rows">
            @foreach ($products as $product)
                <li class="flex flex-wrap items-center gap-4 p-4">
                    <span class="thumb h-16 w-16"><x-product-image :product="$product" /></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2"><a href="{{ route('products.show', $product) }}" class="break-words font-bold hover:text-brand">{{ $product->title }}</a><span class="badge badge-{{ $product->status }}">{{ \App\Models\Product::STATUSES[$product->status] ?? $product->status }}</span></div>
                        <p class="text-sm text-muted">{{ $product->user->name }}، {{ number_format($product->price, 0) }} ₪</p>
                    </div>
                    @if (auth()->user()->hasPermission('delete'))
                        <form method="POST" action="{{ route('products.destroy', $product) }}" class="flex items-center gap-2" data-confirm="حذف «{{ $product->title }}» من الموقع نهائيًا؟">@csrf @method('DELETE')@if($product->user_id !== auth()->id())<input name="reason" required maxlength="300" placeholder="سبب الحذف" aria-label="سبب الحذف" class="input ml-2 w-44">@endif<button class="btn-danger">حذف</button></form>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
    {{ $products->links() }}
</x-admin>
