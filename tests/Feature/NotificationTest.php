<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_hears_about_new_products_and_dashboard_opens(): void
    {
        $admin = User::factory()->owner()->create();
        Product::factory()->create(['status' => 'pending']);
        $this->actingAs($admin)->getJson('/notifications/poll')->assertJson(['count' => 1]);
        $this->get('/admin')->assertOk()->assertSee('منتجات آخر 7 أيام');
    }

    public function test_only_the_owner_sees_the_users_list(): void
    {
        $user = User::factory()->create(['email' => 'sami@example.com']);
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
        $this->flushSession();
        $this->actingAs(User::factory()->owner()->create())->get('/admin/users')->assertOk()->assertSee('sami@example.com');
    }

    public function test_seller_is_told_about_contact_once_and_about_deletion(): void
    {
        $product = Product::factory()->create();
        $this->actingAs(User::factory()->create());
        $this->post("/products/{$product->id}/contact")->assertSessionHas('revealed');
        $this->post("/products/{$product->id}/contact");
        $this->assertSame(1, $product->user->notifications()->count());

        $this->actingAs(User::factory()->owner()->create());
        $this->delete("/products/{$product->id}")->assertSessionHasErrors('reason');
        $this->delete("/products/{$product->id}", ['reason' => 'محتوى مخالف'])->assertSessionHas('success');
        $this->actingAs($product->user)->get('/notifications')->assertOk()->assertSee('محتوى مخالف');
        $this->assertSame(0, $product->user->unreadNotifications()->count());
    }
}
