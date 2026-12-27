<x-app-layout title="المنتجات">
    <div class="wrap py-6 sm:py-8">
        <x-flash />
        <x-page-title title="المنتجات" :text="'عدد النتائج: '.$products->total()" />
        <x-ads placement="products_top" />

        @php
            $current = request('category_id', request('category'));
            // الضغط على فئة يُبقي البحث وباقي التصفية كما هي
            $filters = array_filter(request()->only(['city', 'sale_type', 'sort', 'condition', 'min_price', 'max_price']) + ['q' => request('q', request('search'))]);
            $chips = $categories->flatMap(fn ($cat) => [$cat, ...$cat->children])->pluck('name_ar', 'id')->prepend('كل الفئات', '');
        @endphp
        <nav aria-label="الفئات" class="mb-4 flex flex-wrap gap-2">
            @foreach ($chips as $id => $name)
                <a href="{{ route('products.index', $filters + ($id ? ['category_id' => $id] : [])) }}" class="{{ (string) $id === (string) $current ? 'btn-primary' : 'btn' }}" @if((string) $id === (string) $current) aria-current="true" @endif>{{ $name }}</a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('products.index') }}" class="card-pad mb-6 grid grid-cols-2 gap-3 lg:grid-cols-6">
            <input type="search" name="q" value="{{ request('q', request('search')) }}" placeholder="اسم المنتج" aria-label="بحث" class="input col-span-2">
            @if ($current)<input type="hidden" name="category_id" value="{{ $current }}">@endif
            <select name="city" aria-label="المدينة" class="input">
                <option value="">كل المدن</option>
                @foreach (\App\Support\Cities::ALL as $key => $city)<option value="{{ $key }}" @selected(request('city') === $key)>{{ $city }}</option>@endforeach
            </select>
            <select name="sale_type" aria-label="نوع البيع" class="input">
                <option value="">ثابت ومزاد</option>
                <option value="fixed" @selected(request('sale_type') === 'fixed')>سعر ثابت</option>
                <option value="auction" @selected(request('sale_type') === 'auction')>مزاد</option>
            </select>
            <select name="sort" aria-label="الترتيب" class="input col-span-2 lg:col-span-1">
                <option value="latest">الأحدث</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>الأقل سعرًا</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>الأعلى سعرًا</option>
                <option value="popular" @selected(request('sort') === 'popular')>الأكثر مشاهدة</option>
            </select>
            <div class="col-span-2 flex gap-2 lg:col-span-1"><button class="btn-primary flex-1">بحث</button><a href="{{ route('products.index') }}" class="btn">مسح</a></div>
        </form>

        @if ($products->isEmpty())
            <div class="empty">لا توجد منتجات مطابقة. جرّب كلمة أخرى أو امسح التصفية.</div>
        @else
            <div class="grid-cards">@foreach ($products as $product)<x-product-card :product="$product" />@endforeach</div>
        @endif
        {{ $products->links() }}
    </div>
</x-app-layout>
