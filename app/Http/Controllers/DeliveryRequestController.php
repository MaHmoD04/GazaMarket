<?php

namespace App\Http\Controllers;

use App\Models\DeliveryProvider;
use App\Models\DeliveryRequest;
use App\Models\Product;
use App\Support\AccountRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** المشتري يختار ديليفري من الموجودين، والديليفري يقبل أو يعتذر ثم يسلّم. */
class DeliveryRequestController extends Controller
{
    public function create(Product $product)
    {
        abort_unless($product->canBeDeliveredTo(Auth::user()), 404);
        $providers = DeliveryProvider::with('user')->verified()->available()
            // من يغطي مدينة المنتج يظهر أولًا
            ->orderByRaw('CASE WHEN coverage_areas LIKE ? THEN 0 ELSE 1 END', ['%'.$product->city.'%'])
            ->orderByDesc('average_rating')->orderBy('delivery_price')->limit(50)->get();

        return view('delivery.request', compact('product', 'providers'));
    }

    public function store(Request $request, Product $product)
    {
        abort_unless($product->canBeDeliveredTo(Auth::user()), 404);
        $data = $request->validate([
            'delivery_provider_id' => ['required', 'integer'],
            'phone' => ['required', AccountRules::PHONE],
            'address' => ['required', 'string', 'min:5', 'max:300'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $provider = DeliveryProvider::verified()->available()->find($data['delivery_provider_id']);
        if (! $provider) {
            return back()->withInput()->with('error', 'هذا الديليفري لم يعد متاحًا، اختر غيره.');
        }
        if (Auth::user()->deliveryRequests()->where('product_id', $product->id)->whereIn('status', DeliveryRequest::OPEN)->exists()) {
            return redirect()->route('delivery.requests')->with('error', 'لديك طلب توصيل مفتوح لهذا المنتج.');
        }

        Auth::user()->deliveryRequests()->create([
            ...$data,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'price' => $provider->delivery_price,
        ]);

        $product->user->notify(new \App\Notifications\MarketAlert(Auth::user()->name." يريد شراء «{$product->title}» وطلب توصيلًا", route('products.show', $product)));

        return redirect()->route('delivery.requests')->with('success', 'وصل طلبك إلى الديليفري، وسيظهر رده هنا.');
    }

    /** طلبات المشتري */
    public function mine()
    {
        $requests = Auth::user()->deliveryRequests()->with(['deliveryProvider.user', 'product'])->latest('id')->paginate(15);

        return view('delivery.requests', compact('requests'));
    }

    /** المشتري يلغي قبل أن يقبل الديليفري */
    public function cancel(DeliveryRequest $deliveryRequest)
    {
        abort_unless($deliveryRequest->buyer_id === Auth::id(), 403);

        return $deliveryRequest->moveTo('cancelled', from: 'pending')
            ? back()->with('success', 'تم إلغاء طلب التوصيل.')
            : back()->with('error', 'لا يمكن إلغاء الطلب بعد رد الديليفري عليه.');
    }

    /** صفحة عمل الديليفري */
    public function jobs()
    {
        $provider = $this->provider();
        $jobs = $provider->requests()->with(['buyer', 'product.user'])->latest('id')->paginate(15);
        $provider->requests()->where('provider_seen', false)->update(['provider_seen' => true]);

        return view('delivery.jobs', compact('provider', 'jobs'));
    }

    public function answer(Request $request, DeliveryRequest $deliveryRequest)
    {
        abort_unless($deliveryRequest->delivery_provider_id === $this->provider()->id, 403);
        $status = $request->validate(['status' => ['required', 'in:accepted,rejected,delivered']])['status'];
        $done = $deliveryRequest->moveTo($status, from: $status === 'delivered' ? 'accepted' : 'pending');

        return $done
            ? back()->with('success', 'تم تحديث الطلب: '.DeliveryRequest::STATUSES[$status])
            : back()->with('error', 'تغيّرت حالة الطلب، راجعها من القائمة.');
    }

    /** تعديل بيانات العمل. من رُفض طلبه يعود إلى المراجعة بعد التعديل. */
    public function updateProfile(Request $request)
    {
        $data = $request->validate(AccountRules::provider());
        $this->provider()->update([
            'vehicle_type' => $data['vehicle_type'],
            'coverage_areas' => $data['areas'],
            'delivery_price' => $data['delivery_price'],
            'is_available' => $request->boolean('is_available'),
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'تم حفظ بياناتك.');
    }

    private function provider(): DeliveryProvider
    {
        // حساب ديليفري قديم بلا سجل: ننشئ له سجلًا ينتظر المراجعة
        return Auth::user()->deliveryProvider ?? Auth::user()->deliveryProvider()->create(['is_verified' => false, 'is_available' => true])->refresh();
    }
}
