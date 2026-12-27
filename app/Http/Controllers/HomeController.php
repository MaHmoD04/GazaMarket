<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Auction;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        Auction::closeExpired();

        $latestProducts = Product::with(['primaryImage', 'category', 'user'])
            ->where('status', 'approved')
            ->latest()
            ->take(8)
            ->get();

        $endingAuctions = Auction::with(['product.primaryImage'])
            ->live()
            ->orderBy('end_time')
            ->take(4)
            ->get();

        $categories = Category::active()->parents()->orderBy('id')->get();

        return view('home', compact('latestProducts', 'endingAuctions', 'categories'));
    }
}