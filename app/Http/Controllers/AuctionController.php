<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Bid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuctionController extends Controller
{
    public function bid(Request $request, Auction $auction)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        // منتج لم تقبله الإدارة غير معروض أصلًا
        abort_if(in_array($auction->product->status, ['pending', 'rejected'], true), 404);

        if (!$auction->isActive()) {
            return back()->with('error', 'المزاد غير نشط أو انتهى.');
        }

        $amount = (float) $request->amount;

        if (!$auction->canBid($amount)) {
            return back()->with('error', 'المبلغ يجب أن يكون أعلى من السعر الحالي بمقدار التزايد الأدنى على الأقل.');
        }

        // Prevent owner from bidding on own auction
        if ($auction->product->user_id === Auth::id()) {
            return back()->with('error', 'لا يمكنك المزايدة على منتجك.');
        }

        try {
            $auction->placeBid(Auth::user(), $amount);
            $auction->product->user->notify(new \App\Notifications\MarketAlert(Auth::user()->name.' زايد بمبلغ '.number_format($amount, 2)." ₪ على «{$auction->product->title}»", route('products.show', $auction->product)));
            return back()->with('success', 'تمت المزايدة بنجاح. السعر الحالي: ' . number_format($amount, 2) . ' ₪');
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /** المستخدم يلغي مزايدته ما دام المزاد مفتوحًا */
    public function withdraw(Auction $auction)
    {
        return $auction->withdrawBids(Auth::user())
            ? back()->with('success', 'تم إلغاء مزايدتك، ورجع السعر إلى أعلى مزايدة باقية.')
            : back()->with('error', 'لا يمكن الإلغاء: المزاد انتهى أو ليس لك مزايدة عليه.');
    }

    /** المزادات التي زايد عليها المستخدم */
    public function myBids()
    {
        Auction::closeExpired();
        $auctions = Auction::whereHas('bids', fn ($q) => $q->where('user_id', Auth::id()))
            ->with(['product.primaryImage'])
            ->withMax(['bids as my_bid' => fn ($q) => $q->where('user_id', Auth::id())], 'amount')
            ->latest('end_time')
            ->paginate(12);

        return view('auctions.my-bids', compact('auctions'));
    }

    public function index(Request $request)
    {
        Auction::closeExpired();
        $search = $request->string('search')->trim()->toString();
        $auctions = Auction::with(['product.primaryImage', 'product.category'])
            ->live()
            ->when($search !== '', fn ($q) => $q->whereHas('product', fn ($p) => $p->search($search)))
            ->orderBy('end_time')
            ->paginate(12)
            ->withQueryString();

        return view('auctions.index', compact('auctions'));
    }

    // صفحة مزايدات على منتجاتي - للبائع
    public function sellerBids()
    {
        $bids = Bid::whereHas('auction.product', fn($q) => $q->where('user_id', Auth::id()))
            ->with(['auction.product', 'user'])
            ->latest()
            ->paginate(20);

        // أول ما يفتح الصفحة، اعتبره شافهم كلهم
        Bid::whereHas('auction.product', fn($q) => $q->where('user_id', Auth::id()))
            ->where('seller_seen', false)
            ->update(['seller_seen' => true]);

        return view('auctions.seller-bids', compact('bids'));
    }

    // البائع ينهي المزاد ويقبل أعلى مزايدة
    public function closeEarly(Auction $auction)
    {
        if ($auction->product->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$auction->isActive()) {
            return back()->with('error', 'المزاد منتهي أصلاً.');
        }

        $auction->finish();

        return back()->with('success', $auction->winner_id
            ? 'تم إنهاء المزاد وقبول أعلى مزايدة.'
            : 'تم إنهاء المزاد دون بيع، لأنه لا توجد مزايدات.');
    }
}