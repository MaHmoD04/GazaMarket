<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryProvider;
use Illuminate\Http\Request;

class DeliveryProviderController extends Controller
{
    public function index()
    {
        $providers = DeliveryProvider::with('user')->orderBy('is_verified')->latest('id')->paginate(20);

        return view('admin.providers', compact('providers'));
    }

    public function approve(DeliveryProvider $provider)
    {
        $provider->update(['is_verified' => true, 'rejection_reason' => null]);

        return back()->with('success', "تم اعتماد {$provider->user->name}، وسيظهر للمشترين.");
    }

    public function reject(Request $request, DeliveryProvider $provider)
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:500']]);
        $provider->update(['is_verified' => false, 'rejection_reason' => $data['rejection_reason']]);

        return back()->with('success', "تم رفض {$provider->user->name}.");
    }
}
