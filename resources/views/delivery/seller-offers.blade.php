<x-app-layout title="عروض التوصيل">
    <div class="wrap max-w-5xl py-6 sm:py-8">
        <x-flash />
        <x-page-title title="عروض التوصيل على منتجاتي" text="عروض قدّمها عمال الديليفري لتوصيل منتجاتك." />
        @if ($offers->isEmpty())
            <div class="empty">لا توجد عروض توصيل على منتجاتك بعد.</div>
        @else
            <ul class="card rows">
                @foreach ($offers as $offer)
                    <li class="px-4 py-2"><a href="{{ route('products.show', $offer->product) }}" class="text-link">{{ $offer->product->title }}</a>@include('delivery.offer-row')</li>
                @endforeach
            </ul>
        @endif
        {{ $offers->links() }}
    </div>
</x-app-layout>
