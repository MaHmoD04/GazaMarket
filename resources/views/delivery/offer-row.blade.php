<div class="flex flex-wrap items-center justify-between gap-3 py-3">
    <div class="min-w-0">
        <b>{{ $offer->deliveryProvider->user->name ?? 'مزود توصيل' }}</b> <b class="text-brand">{{ number_format($offer->price, 0) }} ₪</b>
        @if ($offer->estimated_days)<span class="text-sm text-muted">خلال {{ $offer->estimated_days }} يوم</span>@endif
        @if ($offer->notes)<p class="break-words text-sm text-muted">{{ $offer->notes }}</p>@endif
    </div>
    @if ($offer->status === 'pending')
        <div class="flex gap-2">
            <form method="POST" action="{{ route('delivery.offers.accept', $offer) }}">@csrf<button class="btn-primary">قبول</button></form>
            <form method="POST" action="{{ route('delivery.offers.reject', $offer) }}">@csrf<button class="btn-danger">رفض</button></form>
        </div>
    @else
        <span class="badge badge-{{ $offer->status }}">{{ $offer->status === 'accepted' ? 'مقبول' : 'مرفوض' }}</span>
    @endif
</div>
