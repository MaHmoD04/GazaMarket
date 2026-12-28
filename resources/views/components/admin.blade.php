@props(['title', 'text' => null])
@php
    $me = auth()->user();
    $links = array_filter([
        ['admin.dashboard', 'نظرة عامة', true, 0],
        ['admin.products.pending', 'طلبات المنتجات', $me->hasPermission('approve'), $me->hasPermission('approve') ? \App\Models\Product::pending()->count() : 0],
        ['admin.products.index', 'كل المنتجات', true, 0],
        ['admin.providers.index', 'عمال الديليفري', $me->hasPermission('delivery'), $me->hasPermission('delivery') ? \App\Models\DeliveryProvider::awaitingReview()->count() : 0],
        ['admin.ads.index', 'الإعلانات', $me->hasPermission('ads'), 0],
        ['admin.users.index', 'المستخدمون', $me->isOwner(), 0],
        ['admin.admins.index', 'فريق الأدمن', $me->isOwner(), 0],
    ], fn ($link) => $link[2]);
@endphp
<x-app-layout :title="$title">
    <div class="wrap grid items-start gap-6 py-6 sm:py-8 lg:grid-cols-[220px_minmax(0,1fr)]">
        <nav aria-label="لوحة الأدمن" class="card flex gap-1 overflow-x-auto overflow-y-hidden p-2 lg:sticky lg:top-6 lg:flex-col">
            @foreach ($links as [$route, $label, , $count])
                <a href="{{ route($route) }}" class="side-item" @if(request()->routeIs($route)) aria-current="page" @endif>{{ $label }} @if($count)<span class="count">{{ $count }}</span>@endif</a>
            @endforeach
        </nav>
        <div class="min-w-0">
            <x-page-title :title="$title" :text="$text" />
            {{ $slot }}
        </div>
    </div>
</x-app-layout>
