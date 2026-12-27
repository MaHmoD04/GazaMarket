<x-app-layout>
    <section class="border-b border-line bg-white">
        <div class="wrap py-8 sm:py-10">
            <h1 class="sm:text-4xl">على شو بتدور اليوم؟</h1>
            <form action="{{ route('products.index') }}" method="GET" role="search" class="mt-5 flex max-w-2xl gap-2">
                <input type="search" name="search" placeholder="اسم المنتج" aria-label="ابحث عن منتج" class="input min-w-0">
                <button class="btn-primary px-6"><x-icon name="search" class="h-4 w-4" />بحث</button>
            </form>
            <nav aria-label="الفئات" class="mt-5 flex gap-2 overflow-x-auto overflow-y-hidden pb-1">
                <a href="{{ route('products.index') }}" class="btn">كل الفئات</a>
                @foreach ($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->id]) }}" class="btn">{{ $category->name_ar }}</a>
                @endforeach
            </nav>
        </div>
    </section>

    <div class="wrap py-8">
        <x-flash />
        <x-ads placement="home_top" />

        <section class="mb-10">
            <div class="mb-4 flex items-center justify-between"><h2>أحدث المنتجات</h2><a href="{{ route('products.index') }}" class="text-link">عرض الكل</a></div>
            @if ($latestProducts->isEmpty())
                <div class="empty">لا توجد منتجات معروضة بعد.</div>
            @else
                <div class="grid-cards">@foreach ($latestProducts as $product)<x-product-card :product="$product" />@endforeach</div>
            @endif
        </section>

        <x-ads placement="home_middle" />

        <section>
            <div class="mb-4 flex items-center justify-between"><h2>مزادات تنتهي قريبًا</h2><a href="{{ route('auctions.index') }}" class="text-link">كل المزادات</a></div>
            @if ($endingAuctions->isEmpty())
                <div class="empty">لا توجد مزادات مفتوحة حاليًا.</div>
            @else
                <div class="grid-cards">@foreach ($endingAuctions as $auction)<x-product-card :product="$auction->product" :auction="$auction" />@endforeach</div>
            @endif
        </section>
    </div>
</x-app-layout>
