@php
    $me = auth()->user();
    $id = $me?->id;
    $delivery = (bool) $me?->isDelivery();
    $newJobs = $delivery ? ($me->deliveryProvider?->requests()->where('provider_seen', false)->count() ?? 0) : 0;
    $newOffers = (! $me || $delivery) ? 0 : \App\Models\DeliveryOffer::whereHas('product', fn ($q) => $q->where('user_id', $id))->where('seller_seen', false)->where('status', 'pending')->count();
    $newBids = (! $me || $delivery) ? 0 : \App\Models\Bid::whereHas('auction.product', fn ($q) => $q->where('user_id', $id))->where('seller_seen', false)->count();
    $main = [['home', 'الرئيسية', 0], ['products.index', 'المنتجات', 0], ['auctions.index', 'المزادات', 0]];
    if ($delivery) {
        $main[] = ['delivery.jobs', 'طلبات التوصيل', $newJobs];
        $main[] = ['delivery.my', 'عروضي', 0];
    }
    if ($me?->isAdmin()) {
        $main[] = ['admin.dashboard', 'لوحة الأدمن', 0];
    }
    $account = (! $me || $delivery) ? [] : [
        ['products.my', 'منتجاتي', 0],
        ['auctions.my-bids', 'مزايداتي', 0],
        ['auctions.seller-bids', 'المزايدات على منتجاتي', $newBids],
        ['delivery.requests', 'طلبات التوصيل', 0],
        ['delivery.seller-offers', 'عروض التوصيل على منتجاتي', $newOffers],
    ];
    if ($me) {
        $account[] = ['profile.edit', 'الملف الشخصي', 0];
    }
@endphp
{{-- شريط التواصل للإعلانات --}}
@php $adsPhone = \App\Models\Setting::adsPhone(); @endphp
<div class="bg-brand-dark text-white">
    <p class="wrap flex items-center justify-center gap-2 py-2 text-center text-sm font-medium"><x-icon name="megaphone" class="h-4 w-4" /><span>بدك تعلن في الموقع؟ تواصل معنا على الرقم <a href="tel:{{ $adsPhone }}" dir="ltr" class="font-extrabold underline underline-offset-4">{{ $adsPhone }}</a></span></p>
</div>
<header x-data="{ open: false }" class="bg-brand text-white">
    <div class="wrap flex h-16 items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-xl font-extrabold"><span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-brand"><x-icon name="bag" /></span>سوق غزة</a>

        <nav aria-label="القائمة الرئيسية" class="hidden items-center gap-1 lg:flex">
            @foreach ($main as [$route, $label, $count])
                <a href="{{ route($route) }}" class="nav-item" @if(request()->routeIs($route)) aria-current="page" @endif>{{ $label }} @if($count)<span class="count">{{ $count }}</span>@endif</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            @unless ($delivery)
                <a href="{{ route('products.create') }}" class="btn-accent"><x-icon name="plus" class="h-4 w-4" />أضف منتجًا</a>
            @endunless
            @auth @php $unread = $me->unreadNotifications()->count(); @endphp<a href="{{ route('notifications') }}" class="nav-item relative" aria-label="الإشعارات"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 17V11a6 6 0 0 1 12 0v6l2 1H4l2-1zM10 21h4"/></svg>@if($unread)<span class="count">{{ $unread }}</span>@endif</a>@endauth
            @guest<a href="{{ route('login') }}" class="nav-item hidden border border-white/25 sm:flex"><x-icon name="user" class="h-4 w-4" />دخول</a>@endguest
            @auth
            <div class="hidden lg:block">
                <x-dropdown width="w-64">
                    <x-slot name="trigger">
                        <button type="button" class="nav-item border border-white/25"><x-icon name="user" class="h-4 w-4" /><span class="max-w-[130px] truncate">{{ $me->name }}</span>@if($newBids + $newOffers)<span class="count">{{ $newBids + $newOffers }}</span>@endif<x-icon name="down" class="h-4 w-4" /></button>
                    </x-slot>
                    <x-slot name="content">
                        @foreach ($account as [$route, $label, $count])
                            <x-dropdown-link :href="route($route)" class="flex items-center justify-between">{{ $label }} @if($count)<span class="count">{{ $count }}</span>@endif</x-dropdown-link>
                        @endforeach
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-line">@csrf<button class="block w-full px-4 py-2 text-start text-sm font-bold text-red-700 hover:bg-red-50">تسجيل الخروج</button></form>
                    </x-slot>
                </x-dropdown>
            </div>
            @endauth
            <button type="button" @click="open = !open" :aria-expanded="open" aria-label="القائمة" class="relative rounded-lg p-2 hover:bg-white/10 lg:hidden"><x-icon name="menu" class="h-6 w-6" />@if($newBids + $newOffers + $newJobs)<span class="absolute left-1 top-1 h-2.5 w-2.5 rounded-full bg-accent ring-2 ring-white"></span>@endif</button>
        </div>
    </div>
    <nav x-show="open" x-cloak aria-label="قائمة الجوال" class="wrap grid gap-1 border-t border-white/15 py-3 lg:hidden">
        @foreach ([...$main, ...$account] as [$route, $label, $count])
            <a href="{{ route($route) }}" class="nav-item" @if(request()->routeIs($route)) aria-current="page" @endif>{{ $label }} @if($count)<span class="count">{{ $count }}</span>@endif</a>
        @endforeach
        @auth<form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-item w-full">تسجيل الخروج</button></form>@else<a href="{{ route('login') }}" class="nav-item">دخول</a><a href="{{ route('register') }}" class="nav-item">إنشاء حساب</a>@endauth
    </nav>
    <div class="stitch h-[22px]" style="background-size:22px"></div>
</header>
