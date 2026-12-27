<x-admin title="عمال الديليفري" text="لا يظهر الديليفري للمشترين إلا بعد قبوله.">
    @if ($providers->isEmpty())
        <div class="empty">لم يسجّل أي ديليفري بعد.</div>
    @else
        <ul class="card rows">
            @foreach ($providers as $provider)
                @php $state = $provider->state(); @endphp
                <li class="flex flex-wrap items-center justify-between gap-4 p-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2"><b>{{ $provider->user->name }}</b><span class="badge badge-{{ $state }}">{{ ['pending' => 'بانتظار الموافقة', 'approved' => 'معتمد', 'rejected' => 'مرفوض'][$state] }}</span></div>
                        <p class="text-sm text-muted">{{ $provider->vehicle_type ?: 'بلا وسيلة' }}، {{ $provider->delivery_price ? number_format($provider->delivery_price, 0).' ₪' : 'بلا سعر' }}، {{ implode('، ', array_map([\App\Support\Cities::class, 'name'], $provider->areas())) ?: 'بلا مناطق' }}</p>
                        @if ($provider->user->phone)<a href="tel:{{ $provider->user->phone }}" dir="ltr" class="text-link text-sm">{{ $provider->user->phone }}</a>@endif
                        @if ($provider->rejection_reason)<p class="text-sm text-red-700">سبب الرفض: {{ $provider->rejection_reason }}</p>@endif
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @if ($state !== 'approved')<form method="POST" action="{{ route('admin.providers.approve', $provider) }}">@csrf<button class="btn-primary">قبول</button></form>@endif
                        @if ($state !== 'rejected')<x-reject-form :action="route('admin.providers.reject', $provider)" />@endif
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
    {{ $providers->links() }}
</x-admin>
