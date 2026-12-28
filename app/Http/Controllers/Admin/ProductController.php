<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function pending()
    {
        $products = Product::with(['user', 'category', 'primaryImage'])
            ->pending()
            ->latest()
            ->paginate(15);

        return view('admin.products.pending', compact('products'));
    }

    public function approve(Product $product)
    {
        if (!in_array($product->status, ['pending', 'rejected'], true)) {
            return back()->with('error', 'هذا المنتج ليس بانتظار الموافقة.');
        }
        $product->approve();
        $product->user->notify(new \App\Notifications\MarketAlert("قبلت الإدارة منتجك «{$product->title}»", route('products.show', $product)));

        return back()->with('success', 'تمت الموافقة على المنتج بنجاح.');
    }

    public function reject(Request $request, Product $product)
    {
        if ($product->status !== 'pending') {
            return back()->with('error', 'هذا المنتج ليس بانتظار الموافقة.');
        }
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $product->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        $product->user->notify(new \App\Notifications\MarketAlert("رفضت الإدارة منتجك «{$product->title}». السبب: {$request->rejection_reason}", route('products.show', $product)));

        return back()->with('success', 'تم رفض المنتج.');
    }

    public function all(Request $request)
    {
        $search = $request->string('q')->trim()->toString();
        $products = Product::with(['user', 'category', 'primaryImage'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($search !== '', fn ($q) => $q->search($search))
            ->latest()->paginate(20)->withQueryString();
        return view('admin.products.index', compact('products'));
    }
}
