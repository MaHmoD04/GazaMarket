<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Auction;
use App\Notifications\MarketAlert;
use Illuminate\Support\Facades\Cache;
use App\Support\AccountRules;
use App\Support\Cities;
use App\Support\PublicImage;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['primaryImage', 'category', 'user'])
            ->approved();

        // Search - يقبل q أو search
        $search = $request->input('q', $request->input('search'));
        if (!empty($search)) {
            $query->search((string) $search);
        }

        // Filters - يقبل category_id أو category
        $categoryId = $request->input('category_id', $request->input('category'));
        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        if ($request->filled('sale_type')) {
            $query->where('sale_type', $request->sale_type);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'popular'    => $query->orderBy('views_count', 'desc'),
            default      => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::active()->parents()->with('children')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        if ($product->isAuction()) {
            Auction::closeExpired();
            $product->refresh();
        }
        $user = Auth::user();

        // قبل موافقة الإدارة لا يراه إلا صاحبه والأدمن، والمباع يراه الفائز أيضًا
        abort_unless($product->isApproved() || ($user && ($product->user_id === $user->id || $user->isAdmin() || $product->isWonBy($user))), 404);

        if ($product->user_id !== $user?->id) {
            $product->incrementViews();
        }
        $product->load(['images', 'category', 'user', 'auction', 'deliveryOffers.deliveryProvider.user']);

        // آخر المزايدات فقط: المزاد النشط قد يكون عليه آلاف المزايدات
        $product->auction?->setRelation('bids', $product->auction->bids()->with('user')->limit(5)->get());
        $myBid = $user ? $product->auction?->bids()->where('user_id', $user->id)->first() : null;

        return view('products.show', compact('product', 'myBid'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string',
            'category_id'    => 'required|exists:categories,id',
            'condition'      => 'required|in:new,used_like_new,used_good,used_fair',
            'price'          => 'required|numeric|min:0',
            'sale_type'      => 'required|in:fixed,auction',
            'location'       => 'required|string|max:150',
            'city'           => ['required', Rule::in(array_keys(Cities::ALL))],
            'contact_phone'  => ['nullable', AccountRules::PHONE],
            'images'         => 'required|array|min:1|max:8',
            'images.*'       => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'min_increment'  => 'nullable|required_if:sale_type,auction|numeric|min:1',
            'auction_days'   => 'nullable|required_if:sale_type,auction|integer|min:1|max:30',
        ]);

        $product = Product::create([
            'user_id'       => Auth::id(),
            'category_id'   => $validated['category_id'],
            'title'         => $validated['title'],
            'description'   => $validated['description'],
            'condition'     => $validated['condition'],
            'price'          => $validated['price'],
            'sale_type'     => $validated['sale_type'],
            'location'      => $validated['location'],
            'city'           => $validated['city'],
            'contact_phone' => $validated['contact_phone'] ?? Auth::user()->phone,
            'status'        => 'pending',
        ]);

        foreach ($request->file('images') as $index => $image) {
            $product->images()->create([
                'image_path' => PublicImage::store($image, 'products'),
                'is_primary' => $index === 0,
                'sort_order' => $index,
            ]);
        }

        if ($validated['sale_type'] === 'auction') {
            Auction::create([
                'product_id'    => $product->id,
                'start_price'   => $validated['price'],
                'current_price' => $validated['price'],
                'min_increment' => $validated['min_increment'],
                'start_time'    => now(),
                'end_time'      => now()->addDays((int) $validated['auction_days']),
                'status'        => 'active',
            ]);
        }

        return redirect()->route('products.my')
            ->with('success', 'تم إضافة المنتج بنجاح وهو قيد المراجعة من الإدارة.');
    }

    /** صاحب المنتج يحذفه، أو أدمن معه صلاحية الحذف */
    public function destroy(Product $product)
    {
        $user = Auth::user();
        $mine = $product->user_id === $user->id;
        abort_unless($mine || $user->hasPermission('delete'), 403);
        // الأدمن يذكر السبب حتى يعرفه صاحب المنتج
        $reason = $mine ? null : request()->validate(['reason' => 'required|string|max:300'], ['reason.required' => 'اكتب سبب الحذف.'])['reason'];
        $owner = $product->user;
        $product->remove();
        if (! $mine) {
            $owner->notify(new MarketAlert("حذفت الإدارة منتجك «{$product->title}». السبب: {$reason}"));
        }

        return redirect()->route($mine ? 'products.my' : 'admin.products.index')->with('success', 'تم حذف المنتج.');
    }

    /** إظهار رقم البائع، مع إشعاره مرة واحدة يوميًا لكل مهتم */
    public function contact(Product $product)
    {
        $user = Auth::user();
        abort_unless(($product->isApproved() || $product->isWonBy($user)) && $product->user_id !== $user->id, 404);
        if (Cache::add("contact:{$user->id}:{$product->id}", true, now()->addDay())) {
            $product->user->notify(new MarketAlert("{$user->name} طلب رقمك للتواصل بخصوص «{$product->title}»".($user->phone ? "، ورقمه {$user->phone}" : ''), route('products.show', $product)));
        }

        return back()->with('revealed', $product->id);
    }

    public function myProducts()
    {
        Auction::closeExpired();
        $products = Auth::user()->products()->with(['primaryImage', 'auction.winner'])->latest()->paginate(10);
        return view('products.my', compact('products'));
    }
}