<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GuestAndGoogleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_browses_then_returns_to_the_product_after_login(): void
    {
        $product = Product::factory()->auction()->create();
        foreach (['/', '/products', '/auctions'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get("/products/{$product->slug}")->assertOk()->assertSee('سجّل الدخول لتزايد')->assertDontSee($product->contact_phone.'"', false);
        $this->get("/products/{$product->slug}/join")->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->post('/login', ['login' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('products.join', $product))->assertSessionHas('success');
    }

    public function test_google_login_creates_an_account(): void
    {
        $this->google('new@gmail.com')->assertRedirect(route('profile.edit'));
        $this->assertAuthenticated();
        $this->assertSame('user', User::firstWhere('email', 'new@gmail.com')->role);
    }

    public function test_google_replaces_the_password_of_an_unverified_account_and_skips_admins(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'a@gmail.com']);
        $this->google('a@gmail.com');
        $this->assertFalse(Hash::check('password', $user->fresh()->password));
        auth()->logout();

        User::factory()->owner()->create(['email' => 'boss@gmail.com']);
        $this->google('boss@gmail.com')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_google_rejects_a_wrong_state(): void
    {
        $this->withSession(['google_state' => 'right'])->get('/auth/google/callback?state=wrong&code=x')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    private function google(string $email)
    {
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::fake([
            'oauth2.googleapis.com/*' => Http::response(['access_token' => 't']),
            'openidconnect.googleapis.com/*' => Http::response(['sub' => md5($email), 'email' => $email, 'email_verified' => true, 'name' => 'سامي']),
        ]);

        return $this->withSession(['google_state' => 's'])->get('/auth/google/callback?state=s&code=c');
    }
}
