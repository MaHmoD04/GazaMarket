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

        return view('admin.dashboard', compact('stats', 'latestPending', 'latestReports'));
    }
}
