<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** قواعد بيانات الحساب المشتركة بين تسجيل المستخدم والديليفري والأدمن والملف الشخصي */
class AccountRules
{
    public const PHONE = 'regex:/^05\d{8}$/';

    /** البريد واسم المستخدم يُحفظان بأحرف صغيرة حتى لا يتكرر الاسم بشكلين */
    public static function normalize(Request $request): void
    {
        $request->merge([
            'username' => mb_strtolower(trim((string) $request->input('username'))),
            'email' => mb_strtolower(trim((string) $request->input('email'))),
        ]);
    }

    public static function identity(?User $ignore = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9_.]+$/', Rule::unique(User::class)->ignore($ignore?->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($ignore?->id)],
            'phone' => ['required', self::PHONE],
        ];
    }

    public static function password(): array
    {
        return ['password' => ['required', 'confirmed', Password::defaults()]];
    }

    public static function provider(): array
    {
        return [
            'vehicle_type' => ['required', Rule::in(\App\Models\DeliveryProvider::VEHICLES)],
            'areas' => ['required', 'array', 'min:1'],
            'areas.*' => [Rule::in(array_keys(Cities::ALL))],
            'delivery_price' => ['required', 'numeric', 'min:1', 'max:1000'],
        ];
    }
}
