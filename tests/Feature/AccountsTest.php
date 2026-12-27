<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\UsernameReminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountsTest extends TestCase
{
    use RefreshDatabase;

    private array $account = [
        'name' => 'سامي', 'username' => 'Sami_1', 'email' => 'Sami@example.com', 'phone' => '0591234567',
        'password' => 'secret-pass', 'password_confirmation' => 'secret-pass',
    ];

    public function test_every_page_needs_login(): void
    {
        foreach (['/', '/products', '/auctions', '/my-products', '/my-bids', '/seller-bids', '/my-delivery-requests', '/delivery/jobs', '/admin', '/admin/ads'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
        foreach (['/login', '/register', '/register/delivery', '/forgot-password', '/forgot-password?type=username'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_login_works_with_username_in_any_case(): void
    {
        $user = User::factory()->create(['username' => 'sami']);
        $this->post('/login', ['login' => ' SAMI ', 'password' => 'password'])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_cannot_grant_admin_rights(): void
    {
        $this->post('/register', [...$this->account, 'role' => 'admin', 'is_owner' => 1, 'permissions' => ['approve']])->assertRedirect(route('home'));
        $user = User::firstWhere('username', 'sami_1');
        $this->assertSame('user', $user->role);
        $this->assertFalse((bool) $user->is_owner);
        $this->assertSame('sami@example.com', $user->email);
        $this->assertFalse($user->hasPermission('approve'));
    }

    public function test_username_reminder_is_sent_and_does_not_reveal_accounts(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $known = $this->post('/forgot-password', ['type' => 'username', 'email' => $user->email]);
        Notification::assertSentTo($user, UsernameReminder::class, fn ($n) => str_contains(implode(' ', $n->toMail($user)->introLines), $user->username));
        $message = session('status');
        $this->post('/forgot-password', ['type' => 'username', 'email' => 'nobody@example.com'])->assertSessionHas('status', $message)->assertSessionHasNoErrors();
        $known->assertSessionHasNoErrors();
    }

    public function test_password_mail_is_arabic_and_unknown_email_gets_same_answer(): void
    {
        $user = User::factory()->create();
        $mail = (new \App\Notifications\ResetPasswordLink('tok'))->toMail($user);
        $this->assertSame('استرجاع كلمة السر', $mail->subject);
        $this->assertStringContainsString('tok', $mail->actionUrl);
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('status')->assertSessionHasNoErrors();
    }

    public function test_delivery_registration_waits_for_approval(): void
    {
        $this->post('/register/delivery', [...$this->account, 'vehicle_type' => 'سيارة', 'areas' => ['Gaza', 'رفح'], 'delivery_price' => 20])->assertRedirect(route('delivery.jobs'));
        $user = User::firstWhere('username', 'sami_1');
        $this->assertSame('delivery', $user->role);
        $this->assertSame('pending', $user->deliveryProvider->state());
        $this->assertSame(['Gaza', 'رفح'], $user->deliveryProvider->areas());
        $this->get('/delivery/jobs')->assertOk()->assertSee('قيد المراجعة');
    }

    public function test_delivery_registration_needs_work_details(): void
    {
        $this->post('/register/delivery', $this->account)->assertSessionHasErrors(['vehicle_type', 'areas', 'delivery_price']);
        $this->assertSame(0, User::count());
    }

    public function test_owner_account_cannot_be_deleted(): void
    {
        $owner = User::factory()->owner()->create();
        $this->actingAs($owner)->delete('/profile', ['password' => 'password'])->assertForbidden();
        $this->assertModelExists($owner);
    }
}
