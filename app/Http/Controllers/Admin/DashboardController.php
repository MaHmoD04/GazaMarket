<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Auction;
use App\Models\Report;
use App\Models\DeliveryProvider;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::where('role', 'user')->count(),
            'delivery_providers' => DeliveryProvider::verified()->count(),
            'pending_providers' => DeliveryProvider::awaitingReview()->count(),
            'pending_products' => Product::pending()->count(),
            'approved_products' => Product::approved()->count(),
            'active_auctions' => Auction::live()->count(),
            'pending_reports' => Report::where('status', 'pending')->count(),
        ];

        $latestPending = Product::with('user', 'category')
            ->pending()
            ->latest()
            ->take(5)
            ->get();

        $latestReports = Report::with('reporter', 'product')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // منتجات آخر 7 أيام ليوم بيوم
        $added = Product::where('created_at', '>=', today()->subDays(6))->get(['created_at'])
            ->countBy(fn ($p) => $p->created_at->format('Y-m-d'));
        $week = collect(range(6, 0))->mapWithKeys(function ($back) use ($added) {
            $day = today()->subDays($back);

            return [$day->format('d/m') => $added[$day->format('Y-m-d')] ?? 0];
        });
        $categories = Product::with('category')->approved()->get(['id', 'category_id'])
            ->countBy(fn ($p) => $p->category?->name ?? 'أخرى')->sortDesc()->take(6);

        return view('admin.dashboard', compact('stats', 'latestPending', 'latestReports', 'week', 'categories'));
    }
}
