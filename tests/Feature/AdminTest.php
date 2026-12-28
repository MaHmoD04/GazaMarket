<?php

namespace Tests\Feature;

use App\Models\Ad;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_is_hidden_until_an_admin_approves_it(): void
    {
        $product = Product::factory()->auction()->create(['status' => 'pending', 'title' => 'ثلاجة للبيع']);
        $visitor = User::factory()->create();
        $this->actingAs($visitor);
        foreach (['/', '/products', '/auctions'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('ثلاجة للبيع');
        }
        $this->get("/products/{$product->slug}")->assertNotFound();
        $this->post("/auctions/{$product->auction->id}/bid", ['amount' => 200])->assertNotFound();

        $this->actingAs(User::factory()->admin(['approve'])->create())->post("/admin/products/{$product->id}/approve")->assertSessionHas('success');
        $this->actingAs($visitor);
        foreach (['/', '/products', '/auctions', "/products/{$product->slug}"] as $url) {
            $this->get($url)->assertOk()->assertSee('ثلاجة للبيع');
        }
    }

    public function test_auction_clock_starts_at_approval(): void
    {
        $product = Product::factory()->auction()->create(['status' => 'pending']);
        $this->travel(10)->days();
        $this->artisan('auctions:close');
        $this->actingAs(User::factory()->owner()->create())->post("/admin/products/{$product->id}/approve");
        $auction = $product->fresh()->auction;
        $this->assertTrue($auction->isActive());
        $this->assertEqualsWithDelta(3 * 86400, now()->diffInSeconds($auction->end_time), 5);
    }

    public function test_reject_needs_a_reason_and_owner_sees_it(): void
    {
        $product = Product::factory()->create(['status' => 'pending']);
        $this->actingAs(User::factory()->admin(['approve'])->create());
        $this->post("/admin/products/{$product->id}/reject")->assertSessionHasErrors('rejection_reason');
        $this->post("/admin/products/{$product->id}/reject", ['rejection_reason' => 'الصورة غير واضحة']);
        $this->assertSame('rejected', $product->fresh()->status);
        $this->actingAs($product->user)->get('/my-products')->assertSee('الصورة غير واضحة');
    }

    /** كل صلاحية تفتح قسمها فقط */
    #[DataProvider('permissions')]
    public function test_each_permission_opens_only_its_section(string $mine): void
    {
        $this->actingAs(User::factory()->admin([$mine])->create());
        $this->get('/admin')->assertOk();
        $sections = ['approve' => '/admin/products/pending', 'ads' => '/admin/ads', 'delivery' => '/admin/providers'];
        foreach ($sections as $permission => $url) {
            $this->get($url)->assertStatus($permission === $mine ? 200 : 403);
        }
        $this->get('/admin/admins')->assertForbidden();

        $pending = Product::factory()->create(['status' => 'pending']);
        $this->post("/admin/products/{$pending->id}/approve")->assertStatus($mine === 'approve' ? 302 : 403);
        $this->delete("/products/{$pending->id}")->assertStatus($mine === 'delete' ? 302 : 403);
        $this->post('/admin/ads')->assertStatus($mine === 'ads' ? 302 : 403);
    }

    public static function permissions(): array
    {
        return [['approve'], ['delete'], ['ads'], ['delivery']];
    }

    public function test_normal_users_cannot_reach_admin(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['/admin', '/admin/products', '/admin/ads', '/admin/admins', '/admin/providers'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_owner_manages_the_admin_team(): void
    {
        $owner = User::factory()->owner()->create();
        $user = User::factory()->create(['username' => 'helper']);
        $this->actingAs($owner)->get('/admin/admins')->assertOk();

        $this->post('/admin/admins/promote', ['login' => 'helper', 'permissions' => ['ads']])->assertSessionHas('success');
        $this->assertTrue($user->refresh()->hasPermission('ads'));
        $this->assertFalse($user->hasPermission('delete'));

        $this->put("/admin/admins/{$user->id}", ['permissions' => ['delete', 'approve']]);
        $this->assertSame(['delete', 'approve'], $user->refresh()->permissions);
        $this->put("/admin/admins/{$user->id}", ['permissions' => ['owner']])->assertSessionHasErrors();

        $this->delete("/admin/admins/{$user->id}");
        $this->assertSame('user', $user->refresh()->role);
        $this->assertFalse($user->hasPermission('delete'));

        $this->post('/admin/admins', ['name' => 'جديد', 'username' => 'newadmin', 'email' => 'n@example.com', 'phone' => '0591112223', 'password' => 'secret-pass', 'password_confirmation' => 'secret-pass', 'permissions' => ['approve']])->assertSessionHas('success');
        $new = User::firstWhere('username', 'newadmin');
        $this->assertTrue($new->hasPermission('approve'));
        $this->assertFalse($new->isOwner());

        $this->delete("/admin/admins/{$owner->id}")->assertForbidden();
        $this->flushSession();
        $this->actingAs($new)->post('/admin/admins/promote', ['login' => 'helper', 'permissions' => ['ads']])->assertForbidden();
    }

    public function test_ads_appear_only_in_the_chosen_place(): void
    {
        $pages = ['home_top' => '/', 'home_middle' => '/', 'products_top' => '/products', 'auctions_top' => '/auctions', 'product_page' => '/products/'.Product::factory()->create()->slug];
        $this->assertSame(array_keys(Ad::PLACEMENTS), array_keys($pages));
        $this->actingAs(User::factory()->admin(['ads'])->create());

        foreach ($pages as $placement => $url) {
            $this->post('/admin/ads', ['title' => "إعلان-$placement", 'placement' => $placement, 'link' => 'https://example.com', 'image' => UploadedFile::fake()->image('a.jpg')])->assertSessionHas('success');
        }
        foreach ($pages as $placement => $url) {
            $response = $this->get($url)->assertSee("إعلان-$placement");
            foreach ($pages as $other => $otherUrl) {
                if ($otherUrl !== $url) {
                    $response->assertDontSee("إعلان-$other");
                }
            }
        }

        $ad = Ad::first();
        $file = public_path('storage/'.$ad->image_path);
        $this->assertFileExists($file);
        $this->delete("/admin/ads/{$ad->id}");
        $this->assertFileDoesNotExist($file);
    }

    public function test_ad_rejects_bad_links_and_files(): void
    {
        $this->actingAs(User::factory()->owner()->create());
        $ad = ['title' => 'إعلان', 'placement' => 'home_top'];
        $this->post('/admin/ads', [...$ad, 'link' => 'javascript:alert(1)', 'image' => UploadedFile::fake()->image('a.jpg')])->assertSessionHasErrors('link');
        $this->post('/admin/ads', [...$ad, 'image' => UploadedFile::fake()->create('a.php', 5, 'text/x-php')])->assertSessionHasErrors('image');
        $this->post('/admin/ads', [...$ad, 'placement' => 'nowhere', 'image' => UploadedFile::fake()->image('a.jpg')])->assertSessionHasErrors('placement');
        $this->assertSame(0, Ad::count());
    }

    public function test_ads_phone_shows_on_top_and_can_change(): void
    {
        $this->actingAs(User::factory()->create())->get('/')->assertSee('0590000000');
        $this->actingAs(User::factory()->admin(['ads'])->create())->put('/admin/ads/phone', ['ads_phone' => '0567654321']);
        $this->get('/products')->assertSee('0567654321')->assertDontSee('0590000000');
    }
}
