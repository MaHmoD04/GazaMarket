<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOffer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeliveryController extends Controller
{
    public function storeOffer(Request $request, Product $product)
    {
        $user = Auth::user();

        if (!$user->isDelivery() || !$user->deliveryProvider || !$user->deliveryProvider->is_verified) {
            return back()->with('error', 'يجب أن تكون مزود توصيل معتمد لتقديم عرض.');
        }

        abort_unless($product->isApproved(), 404);

        $request->validate([
            'price' => 'required|numeric|min:1',
            'estimated_days' => 'nullable|integer|min:1|max:30',
            'notes' => 'nullable|string|max:500',
        ]);

        $exists = DeliveryOffer::where('delivery_provider_id', $user->deliveryProvider->id)
            ->where('product_id', $product->id)
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return back()->with('error', 'لديك عرض قيد الانتظار لهذا المنتج بالفعل.');
        }

        DeliveryOffer::create([
            'delivery_provider_id' => $user->deliveryProvider->id,
            'product_id' => $product->id,
            'price' => $request->price,
            'estimated_days' => $request->estimated_days,
            'notes' => $request->notes,
            'status' => 'pending',
            'seller_seen' => false,
            'delivery_seen' => true,
        ]);

        return back()->with('success', 'تم إرسال عرض التوصيل بنجاح.');
    }

    public function accept(DeliveryOffer $offer)
    {
        $product = $offer->product;
        if ($product->user_id !== Auth::id()) abort(403);

        if ($offer->status !== 'pending') {
            return back()->with('error', 'تم الرد على هذا العرض من قبل.');
        }

        $offer->update(['status' => 'accepted', 'seller_seen' => true, 'delivery_seen' => false]);

        DeliveryOffer::where('product_id', $product->id)
            ->where('id', '!=', $offer->id)
            ->where('status', 'pending')
            ->update(['status' => 'rejected', 'seller_seen' => true, 'delivery_seen' => false]);

        return back()->with('success', 'تم قبول عرض التوصيل.');
    }

    public function reject(DeliveryOffer $offer)
    {
        $product = $offer->product;
        if ($product->user_id !== Auth::id()) abort(403);

        if ($offer->status !== 'pending') {
            return back()->with('error', 'تم الرد على هذا العرض من قبل.');
        }

        $offer->update(['status' => 'rejected', 'seller_seen' => true, 'delivery_seen' => false]);

        return back()->with('success', 'تم رفض عرض التوصيل.');
    }

    public function myOffers()
    {
        $provider = Auth::user()->deliveryProvider;
        if (!$provider) return redirect()->route('home')->with('error', 'لست مسجلاً كمزود توصيل.');

        $provider->offers()->where('delivery_seen', false)->update(['delivery_seen' => true]);

        $offers = $provider->offers()->with('product')->latest()->paginate(15);
        return view('delivery.my-offers', compact('offers'));
    }

    public function sellerOffers()
    {
        DeliveryOffer::whereHas('product', fn($q) => $q->where('user_id', Auth::id()))
            ->where('seller_seen', false)
            ->update(['seller_seen' => true]);

        $offers = DeliveryOffer::whereHas('product', fn($q) => $q->where('user_id', Auth::id()))
            ->with(['product', 'deliveryProvider.user'])
            ->latest()->paginate(15);

        return view('delivery.seller-offers', compact('offers'));
    }
}