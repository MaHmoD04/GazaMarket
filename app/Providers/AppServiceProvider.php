<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $tell = fn ($user, string $message) => $user?->notify(new \App\Notifications\MarketAlert($message));
        $admins = fn (string $permission, string $message) => \App\Models\User::where('role', 'admin')->get()
            ->filter->hasPermission($permission)->each(fn ($admin) => $tell($admin, $message));

        \App\Models\Product::created(function ($p) use ($admins) {
            if (! $p->isApproved()) {
                $admins('approve', "منتج جديد ينتظر موافقتك: «{$p->title}»");
            }
        });
        \App\Models\DeliveryRequest::created(fn ($r) => $tell($r->deliveryProvider?->user, "طلب توصيل جديد: «{$r->product_title}»"));
        \App\Models\DeliveryOffer::created(fn ($o) => $tell($o->product?->user, "وصلك عرض توصيل على «{$o->product->title}»"));
        \App\Models\DeliveryOffer::updated(function ($o) use ($tell) {
            if ($o->wasChanged('status')) {
                $tell($o->deliveryProvider?->user, ($o->status === 'accepted' ? 'قُبل' : 'رُفض')." عرضك على «{$o->product->title}»");
            }
        });
        \App\Models\DeliveryProvider::created(function ($d) use ($admins) {
            if (! $d->is_verified) {
                $admins('delivery', 'طلب تسجيل ديليفري جديد ينتظر المراجعة');
            }
        });
        \App\Models\DeliveryProvider::updated(function ($d) use ($tell) {
            if ($d->wasChanged('is_verified') && $d->is_verified) {
                $tell($d->user, 'وافقت الإدارة على حسابك كديليفري');
            } elseif ($d->wasChanged('rejection_reason') && $d->rejection_reason) {
                $tell($d->user, "رفضت الإدارة طلبك: {$d->rejection_reason}");
            }
        });
        Paginator::defaultView('components.pagination');
    }
}
