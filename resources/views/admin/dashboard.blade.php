@php
    $me = auth()->user();
    $cards = [
        ['منتجات بانتظار الموافقة', $stats['pending_products'], $me->hasPermission('approve') ? route('admin.products.pending') : null],
        ['منتجات معروضة', $stats['approved_products'], route('admin.products.index', ['status' => 'approved'])],
        ['مزادات مفتوحة', $stats['active_auctions'], route('auctions.index')],
        ['مستخدمون', $stats['users'], null],
        ['ديليفري معتمد', $stats['delivery_providers'], $me->hasPermission('delivery') ? route('admin.providers.index') : null],
        ['طلبات ديليفري جديدة', $stats['pending_providers'], $me->hasPermission('delivery') ? route('admin.providers.index') : null],
    ];
@endphp
<x-admin title="لوحة الأدمن" :text="$me->isOwner() ? 'أنت الأدمن الأساسي ولديك كل الصلاحيات.' : 'صلاحياتك: '.(\App\Support\Permissions::labels($me->permissions ?? []) ?: 'لا توجد')">
    <div class="mb-6 grid grid-cols-2 gap-3 xl:grid-cols-3">
        @foreach ($cards as [$label, $value, $url])
            <{{ $url ? 'a' : 'div' }} @if($url) href="{{ $url }}" @endif class="card p-4 {{ $url ? 'hover:border-brand' : '' }}"><span class="block text-3xl font-extrabold text-brand">{{ $value }}</span><span class="text-sm text-muted">{{ $label }}</span></{{ $url ? 'a' : 'div' }}>
        @endforeach
    </div>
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
