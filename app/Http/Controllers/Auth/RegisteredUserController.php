<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AccountRules;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        AccountRules::normalize($request);
        $data = $request->validate([...AccountRules::identity(), ...AccountRules::password()]);

        return $this->enter($request, User::create([...$data, 'role' => 'user']), route('home'));
    }

    /** تسجيل منفصل لمن يريد العمل في التوصيل. لا يظهر للمشترين قبل موافقة الإدارة. */
    public function createDelivery(): View
    {
        return view('auth.register-delivery');
    }

    public function storeDelivery(Request $request): RedirectResponse
    {
        AccountRules::normalize($request);
        $account = [...AccountRules::identity(), ...AccountRules::password()];
        $data = $request->validate([...$account, ...AccountRules::provider()]);

        $user = DB::transaction(function () use ($data, $account) {
            $user = User::create([...array_intersect_key($data, $account), 'role' => 'delivery']);
            $user->deliveryProvider()->create([
                'vehicle_type' => $data['vehicle_type'],
                'coverage_areas' => $data['areas'],
                'delivery_price' => $data['delivery_price'],
                'is_verified' => false,
                'is_available' => true,
            ]);

            return $user;
        });

        return $this->enter($request, $user, route('delivery.jobs'));
    }

    private function enter(Request $request, User $user, string $to): RedirectResponse
    {
        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended($to)->with('success', 'أهلًا بك في سوق غزة، تم إنشاء حسابك.');
    }
}
