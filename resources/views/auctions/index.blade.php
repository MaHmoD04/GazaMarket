<x-app-layout title="المزادات">
    <div class="wrap py-6 sm:py-8">
        <x-flash />
        <x-page-title title="المزادات" text="المزادات المفتوحة، والأقرب إلى الانتهاء أولًا.">
            <form method="GET" role="search" class="flex w-full gap-2 sm:w-auto"><input type="search" name="search" value="{{ request('search') }}" placeholder="ابحث في المزادات" aria-label="ابحث في المزادات" class="input min-w-0 sm:w-72"><button class="btn-primary">بحث</button></form>
        </x-page-title>
        <x-ads placement="auctions_top" />
        @if ($auctions->isEmpty())
            <div class="empty">لا توجد مزادات مفتوحة حاليًا.</div>
        @else
            <div class="grid-cards">@foreach ($auctions as $auction)<x-product-card :product="$auction->product" :auction="$auction" />@endforeach</div>
        @endif
        {{ $auctions->links() }}
    </div>
</x-app-layout>
