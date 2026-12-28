@php
    $me = auth()->user();
    $cards = [
        ['منتجات بانتظار الموافقة', $stats['pending_products'], $me->hasPermission('approve') ? route('admin.products.pending') : null],
        ['منتجات معروضة', $stats['approved_products'], route('admin.products.index', ['status' => 'approved'])],
        ['مزادات مفتوحة', $stats['active_auctions'], route('auctions.index')],
        ['مستخدمون', $stats['users'], $me->isOwner() ? route('admin.users.index') : null],
        ['ديليفري معتمد', $stats['delivery_providers'], $me->hasPermission('delivery') ? route('admin.providers.index') : null],
        ['طلبات ديليفري جديدة', $stats['pending_providers'], $me->hasPermission('delivery') ? route('admin.providers.index') : null],
    ];
@endphp
<x-admin title="لوحة الأدمن" :text="$me->isOwner() ? 'أنت الأدمن الأساسي ولديك كل الصلاحيات.' : 'صلاحياتك: '.(\App\Support\Permissions::labels($me->permissions ?? []) ?: 'لا توجد')">
    <div class="dash-cards">
        @foreach ($cards as $i => [$label, $value, $url])
            <{{ $url ? 'a' : 'div' }} @if($url) href="{{ $url }}" @endif class="card dash-card" style="--c: {{ ['#d97706', '#0F4C2E', '#C2410C', '#2563eb', '#0f766e', '#7c3aed'][$i] }}">
                <span class="dash-num">{{ $value }}</span><span class="text-sm text-muted">{{ $label }}</span>
            </{{ $url ? 'a' : 'div' }}>
        @endforeach
    </div>
    <div class="mb-6 grid gap-6 xl:grid-cols-2">
        <section class="card-pad">
            <h2>منتجات آخر 7 أيام</h2>
            <div class="dash-bars">
                @foreach ($week as $day => $n)
                    <div><b>{{ $n }}</b><i style="height: {{ round($n / max(1, $week->max()) * 110) + 3 }}px"></i><small>{{ $day }}</small></div>
                @endforeach
            </div>
        </section>
        <section class="card-pad">
            <h2>المعروض حسب الفئة</h2>
            @forelse ($categories as $name => $n)
                <div class="dash-row"><span>{{ $name }}</span><em><i style="width: {{ round($n / $categories->max() * 100) }}%"></i></em><b>{{ $n }}</b></div>
            @empty<p class="py-3 text-muted">لا توجد منتجات معروضة بعد.</p>@endforelse
        </section>
    </div>
    <style>
        .dash-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.75rem;margin-bottom:1.5rem}
        .dash-card{display:block;padding:1.1rem;border-top:4px solid var(--c);transition:transform .15s,box-shadow .15s}
        a.dash-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px #0000001a}
        .dash-num{display:block;font-size:2rem;font-weight:800;color:var(--c)}
        .dash-bars{display:flex;align-items:flex-end;gap:.5rem;margin-top:1rem}
        .dash-bars div{flex:1;display:flex;flex-direction:column;align-items:center;gap:.25rem}
        .dash-bars i{width:100%;max-width:34px;background:#0F4C2E;border-radius:6px 6px 0 0}
        .dash-row{display:grid;grid-template-columns:7rem 1fr 2rem;align-items:center;gap:.75rem;margin-top:.8rem;font-size:.9rem}
        .dash-row em{height:8px;background:#e8ece6;border-radius:9px;overflow:hidden}.dash-row i{display:block;height:100%;background:#C2410C}
    </style>
    <div class="grid items-start gap-6 xl:grid-cols-2">
        <section class="card-pad">
            <h2>أحدث المنتجات المنتظرة</h2>
            <ul class="rows mt-2">
                @forelse ($latestPending as $product)
                    <li class="flex items-center justify-between gap-3 py-3"><div class="min-w-0"><a href="{{ route('products.show', $product) }}" class="text-link break-words">{{ $product->title }}</a><p class="text-sm text-muted">{{ $product->user->name }}، {{ $product->created_at->diffForHumans() }}</p></div>
                        @if ($me->hasPermission('approve'))<form method="POST" action="{{ route('admin.products.approve', $product) }}">@csrf<button class="btn-primary">قبول</button></form>@endif</li>
                @empty<li class="py-3 text-muted">لا توجد منتجات تنتظر.</li>@endforelse
            </ul>
        </section>
        <section class="card-pad">
            <h2>أحدث البلاغات</h2>
            <ul class="rows mt-2">
                @forelse ($latestReports as $report)
                    <li class="py-3"><b>{{ $report->reason }}</b><p class="text-sm text-muted">من {{ $report->reporter->name ?? 'مستخدم' }}</p></li>
                @empty<li class="py-3 text-muted">لا توجد بلاغات جديدة.</li>@endforelse
            </ul>
        </section>
    </div>
</x-admin>
