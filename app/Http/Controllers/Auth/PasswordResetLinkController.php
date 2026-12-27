<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\UsernameReminder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(Request $request): View
    {
        return view('auth.forgot-password', ['mode' => $request->query('type') === 'username' ? 'username' : 'password']);
    }

    /**
     * الرد واحد سواء كان البريد مسجلًا أم لا، حتى لا يستطيع أحد معرفة من له حساب في الموقع.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'type' => ['nullable', 'in:password,username'],
        ]);
        $email = mb_strtolower($data['email']);

        if (($data['type'] ?? 'password') === 'username') {
            User::where('email', $email)->first()?->notify(new UsernameReminder);

            return back()->with('status', 'إذا كان البريد مسجلًا عندنا فستصلك رسالة فيها اسم المستخدم.');
        }

        Password::sendResetLink(['email' => $email]);

        return back()->with('status', 'إذا كان البريد مسجلًا عندنا فستصلك رسالة فيها رابط لتغيير كلمة السر.');
    }
}
