<?php

use App\Http\Controllers\Admin\AdController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeliveryProviderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\DeliveryRequestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// البيع والشراء والحساب تحتاج تسجيل دخول
Route::middleware('auth')->group(function () {
    Route::redirect('/dashboard', '/')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // يدخل الزائر من هنا ليعود إلى المنتج بعد تسجيل الدخول
    Route::get('/products/{product:slug}/join', fn (\App\Models\Product $product) => redirect()->route('products.show', $product))->name('products.join');

    Route::get('/notifications/poll', fn (\Illuminate\Http\Request $request) => [
        'count' => $request->user()->unreadNotifications()->count(),
        'message' => $request->user()->unreadNotifications()->first()?->data['message'],
    ])->name('notifications.poll');

    // الإشعارات: فتح الصفحة يعلّمها مقروءة
    Route::get('/notifications', function (\Illuminate\Http\Request $request) {
        $items = $request->user()->notifications()->paginate(20);
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return view('notifications', compact('items'));
    })->name('notifications');
    Route::post('/products/{product}/contact', [ProductController::class, 'contact'])->middleware('throttle:10,1')->name('products.contact');

    // المنتجات
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/my-products', [ProductController::class, 'myProducts'])->name('products.my');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // المزادات
    Route::get('/my-bids', [AuctionController::class, 'myBids'])->name('auctions.my-bids');
    Route::get('/seller-bids', [AuctionController::class, 'sellerBids'])->name('auctions.seller-bids');
    Route::post('/auctions/{auction}/bid', [AuctionController::class, 'bid'])->name('auctions.bid');
    Route::delete('/auctions/{auction}/bid', [AuctionController::class, 'withdraw'])->name('auctions.withdraw');
    Route::post('/auctions/{auction}/close-early', [AuctionController::class, 'closeEarly'])->name('auctions.close-early');

    // عروض التوصيل للبائع
    Route::post('/products/{product}/delivery-offers', [DeliveryController::class, 'storeOffer'])->name('delivery.offers.store');
    Route::post('/delivery-offers/{offer}/accept', [DeliveryController::class, 'accept'])->name('delivery.offers.accept');
    Route::post('/delivery-offers/{offer}/reject', [DeliveryController::class, 'reject'])->name('delivery.offers.reject');
    Route::get('/seller-delivery-offers', [DeliveryController::class, 'sellerOffers'])->name('delivery.seller-offers');

    // المشتري يختار ديليفري
    Route::get('/products/{product:slug}/delivery', [DeliveryRequestController::class, 'create'])->name('delivery.request');
    Route::post('/products/{product:slug}/delivery', [DeliveryRequestController::class, 'store'])->name('delivery.request.store');
    Route::get('/my-delivery-requests', [DeliveryRequestController::class, 'mine'])->name('delivery.requests');
    Route::post('/delivery-requests/{deliveryRequest}/cancel', [DeliveryRequestController::class, 'cancel'])->name('delivery.requests.cancel');

    // صفحات عامل الديليفري
    Route::middleware('role:delivery')->group(function () {
        Route::get('/delivery/jobs', [DeliveryRequestController::class, 'jobs'])->name('delivery.jobs');
        Route::put('/delivery/profile', [DeliveryRequestController::class, 'updateProfile'])->name('delivery.profile');
        Route::post('/delivery-requests/{deliveryRequest}/answer', [DeliveryRequestController::class, 'answer'])->name('delivery.requests.answer');
        Route::get('/my-delivery-offers', [DeliveryController::class, 'myOffers'])->name('delivery.my');
    });

    // لوحة الأدمن: كل قسم بصلاحيته
    Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/products', [AdminProductController::class, 'all'])->name('products.index');

        Route::middleware('perm:approve')->group(function () {
            Route::get('/products/pending', [AdminProductController::class, 'pending'])->name('products.pending');
            Route::post('/products/{product}/approve', [AdminProductController::class, 'approve'])->name('products.approve');
            Route::post('/products/{product}/reject', [AdminProductController::class, 'reject'])->name('products.reject');
        });

        Route::middleware('perm:ads')->group(function () {
            Route::get('/ads', [AdController::class, 'index'])->name('ads.index');
            Route::post('/ads', [AdController::class, 'store'])->name('ads.store');
            Route::put('/ads/phone', [AdController::class, 'updatePhone'])->name('ads.phone');
            Route::patch('/ads/{ad}', [AdController::class, 'update'])->name('ads.update');
            Route::delete('/ads/{ad}', [AdController::class, 'destroy'])->name('ads.destroy');
        });

        Route::middleware('perm:delivery')->group(function () {
            Route::get('/providers', [DeliveryProviderController::class, 'index'])->name('providers.index');
            Route::post('/providers/{provider}/approve', [DeliveryProviderController::class, 'approve'])->name('providers.approve');
            Route::post('/providers/{provider}/reject', [DeliveryProviderController::class, 'reject'])->name('providers.reject');
        });

        Route::middleware('perm:owner')->group(function () {
            Route::get('/users', function (\Illuminate\Http\Request $request) {
                $q = trim($request->string('q'));
                $users = \App\Models\User::where('role', '!=', 'admin')
                    ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%")))
                    ->latest('id')->paginate(20)->withQueryString();

                return view('admin.users', compact('users', 'q'));
            })->name('users.index');
            Route::get('/admins', [AdminUserController::class, 'index'])->name('admins.index');
            Route::post('/admins', [AdminUserController::class, 'store'])->name('admins.store');
            Route::post('/admins/promote', [AdminUserController::class, 'promote'])->name('admins.promote');
            Route::put('/admins/{user}', [AdminUserController::class, 'update'])->name('admins.update');
            Route::delete('/admins/{user}', [AdminUserController::class, 'destroy'])->name('admins.destroy');
        });
    });
});

// التصفح متاح للجميع. بعد مجموعة auth حتى لا يلتقط {slug} المسار /products/create
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/auctions', [AuctionController::class, 'index'])->name('auctions.index');

require __DIR__.'/auth.php';
