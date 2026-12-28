<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirect(Request $request)
    {
        abort_unless(config('services.google.client_id'), 404);
        $request->session()->put('google_state', $state = Str::random(40));

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => route('google.callback'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]));
    }

    public function callback(Request $request)
    {
        $state = $request->session()->pull('google_state');
        if (! $state || ! hash_equals($state, (string) $request->query('state')) || ! $request->query('code')) {
            return $this->fail();
        }

        try {
            $token = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'code' => $request->query('code'),
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => route('google.callback'),
                'grant_type' => 'authorization_code',
            ])->json('access_token');
            $google = $token ? Http::withToken($token)->timeout(15)->get('https://openidconnect.googleapis.com/v1/userinfo')->json() : null;
        } catch (ConnectionException) {
            return $this->fail();
        }

        if (empty($google['sub']) || empty($google['email']) || empty($google['email_verified'])) {
            return $this->fail();
        }

        $email = mb_strtolower($google['email']);
        $user = User::where('google_id', $google['sub'])->first() ?? User::where('email', $email)->first();

        if ($user?->isAdmin()) {
            return $this->fail('حسابات الإدارة تدخل بكلمة السر فقط.');
        }

        if (! $user) {
            $user = new User(['name' => $google['name'] ?? Str::before($email, '@'), 'email' => $email,
                'username' => $this->username($email), 'password' => Str::random(40), 'role' => 'user']);
        } elseif (! $user->google_id && ! $user->email_verified_at) {
            // الحساب لم يثبت ملكية البريد: قد يكون غيرُ صاحبه أنشأه، فتُلغى كلمة سره القديمة
            $user->forceFill(['password' => Str::random(40), 'remember_token' => Str::random(60)]);
        }
        $user->forceFill(['google_id' => $google['sub'], 'email_verified_at' => $user->email_verified_at ?? now()])->save();

        Auth::login($user);
        $request->session()->regenerate();

        if (! $user->phone) {
            return redirect()->route('profile.edit')->with('success', 'تم تسجيل الدخول. أضف رقم جوالك ليتواصل معك الآخرون.');
        }

        return redirect()->intended(route($user->isDelivery() ? 'delivery.jobs' : 'home'))->with('success', 'تم تسجيل الدخول بنجاح');
    }

    private function fail(string $message = 'تعذّر تسجيل الدخول بحساب Google، حاول مرة أخرى.')
    {
        return redirect()->route('login')->with('error', $message);
    }

    private function username(string $email): string
    {
        $base = substr(preg_replace('/[^a-z0-9_.]/', '', Str::before($email, '@')), 0, 24) ?: 'user';
        $name = strlen($base) < 3 ? $base.'_gz' : $base;
        while (User::where('username', $name)->exists()) {
            $name = $base.random_int(10, 99999);
        }

        return $name;
    }
}
