<x-app-layout title="طلبات التوصيل">
    <div class="wrap max-w-5xl py-6 sm:py-8">
        <x-flash />
        <x-page-title title="طلبات التوصيل" text="الطلبات التي أرسلتها إلى عمال الديليفري." />
        @if ($requests->isEmpty())
            <div class="empty">لا توجد طلبات. افتح أي منتج واضغط «اطلب توصيل».</div>
        @else
            <ul class="card rows">
                @foreach ($requests as $item)
                    @php $courier = $item->deliveryProvider->user; @endphp
                    <li class="flex flex-wrap items-center justify-between gap-4 p-4">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2"><b class="break-words">{{ $item->product_title }}</b><span class="badge badge-{{ $item->status }}">{{ \App\Models\DeliveryRequest::STATUSES[$item->status] }}</span></div>
                            <p class="text-muted">الديليفري: {{ $courier->name }}@if($item->price)، {{ number_format($item->price, 0) }} ₪@endif</p>
                            <p class="break-words text-sm text-muted">إلى: {{ $item->address }}</p>
                        </div>
                        @if ($item->status === 'pending')
                            <form method="POST" action="{{ route('delivery.requests.cancel', $item) }}" data-confirm="إلغاء طلب التوصيل؟">@csrf<button class="btn-danger">إلغاء الطلب</button></form>
                        @elseif ($item->status === 'accepted' && $courier->phone)
                            <a href="tel:{{ $courier->phone }}" class="btn-primary"><x-icon name="phone" class="h-4 w-4" /><span dir="ltr">{{ $courier->phone }}</span></a>
                        @elseif ($item->status === 'rejected' && $item->product?->canBeDeliveredTo(auth()->user()))
                            <a href="{{ route('delivery.request', $item->product) }}" class="btn">اختر ديليفري آخر</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
        {{ $requests->links() }}
    </div>
</x-app-layout>
