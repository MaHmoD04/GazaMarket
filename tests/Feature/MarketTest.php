<?php

namespace Tests\Feature;

use App\Models\Bid;
use App\Models\DeliveryRequest;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MarketTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_adds_then_deletes_a_product_with_its_images(): void
    {
        $category = Product::factory()->create()->category_id;
        $seller = User::factory()->create();
        $form = [
            'title' => 'طاولة خشب', 'description' => 'بحالة جيدة', 'category_id' => $category, 'condition' => 'used_good', 'price' => 80,
            'sale_type' => 'fixed', 'location' => 'النصر', 'city' => 'Gaza', 'contact_phone' => '0591234567', 'min_increment' => '', 'auction_days' => '',
            'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.png')],
        ];
        $this->actingAs($seller)->post('/products', $form)->assertSessionHasNoErrors()->assertRedirect(route('products.my'));
        $product = $seller->products()->first();
        $this->assertSame('pending', $product->status);
        $files = $product->images->map(fn ($i) => public_path('storage/'.$i->image_path));
        $this->assertCount(2, $files);
        $files->each(fn ($f) => $this->assertFileExists($f));

        $this->actingAs(User::factory()->create())->delete("/products/{$product->id}")->assertForbidden();
        $this->actingAs($seller)->delete("/products/{$product->id}")->assertRedirect(route('products.my'));
        $this->assertModelMissing($product);
        $files->each(fn ($f) => $this->assertFileDoesNotExist($f));
    }

    public function test_deleting_an_auction_product_cleans_bids_and_cancels_delivery(): void
    {
        $product = Product::factory()->auction()->create();
        $product->auction->placeBid(User::factory()->create(), 150);
        $courier = User::factory()->delivery()->create()->deliveryProvider;
        $courier->offers()->create(['product_id' => $product->id, 'price' => 10, 'status' => 'pending']);
        $buyer = User::factory()->create();
        $request = $buyer->deliveryRequests()->create(['product_id' => $product->id, 'product_title' => 'x', 'delivery_provider_id' => $courier->id, 'phone' => '0591234567', 'address' => 'غزة الرمال']);

        $this->actingAs($product->user)->delete("/products/{$product->id}");
        $this->assertModelMissing($product);
        $this->assertSame(0, Bid::count());
        $this->assertSame('cancelled', $request->refresh()->status);
        $this->actingAs($buyer)->get('/my-delivery-requests')->assertOk();
    }

    public function test_bidder_can_withdraw_and_price_returns(): void
    {
        $auction = Product::factory()->auction()->create()->auction;
        [$first, $second] = User::factory()->count(2)->create();
        $url = "/auctions/{$auction->id}/bid";

        $this->actingAs($first)->post($url, ['amount' => 105])->assertSessionHas('error');
        $this->post($url, ['amount' => 110])->assertSessionHas('success');
        $this->actingAs($second)->post($url, ['amount' => 150])->assertSessionHas('success');
        $this->get('/my-bids')->assertOk()->assertSee('إلغاء المزايدة');

        $this->delete($url)->assertSessionHas('success');
        $this->assertEquals(110, $auction->refresh()->current_price);
        $this->assertDatabaseHas('bids', ['user_id' => $first->id]);
        $this->delete($url)->assertSessionHas('error');

        $this->actingAs($first)->delete($url);
        $this->assertEquals(100, $auction->refresh()->current_price);
    }

    public function test_no_withdrawal_after_the_auction_ends_and_winner_is_set(): void
    {
        $product = Product::factory()->auction()->create();
        [$winner, $other] = User::factory()->count(2)->create();
        $product->auction->placeBid($other, 120);
        $product->auction->refresh()->placeBid($winner, 200);
        $this->travel(4)->days();

        $this->actingAs($winner)->delete("/auctions/{$product->auction->id}/bid")->assertSessionHas('error');
        $this->get("/products/{$product->slug}")->assertOk()->assertSee('أنت الفائز')->assertSee('اطلب توصيل');
        $this->assertSame('sold', $product->refresh()->status);
        $this->assertSame($winner->id, $product->auction->winner_id);
        $this->actingAs($other)->get("/products/{$product->slug}")->assertNotFound();
        $this->actingAs($product->user)->get('/my-products')->assertSee($winner->name);
    }

    public function test_seller_can_end_early_with_a_winner(): void
    {
        $product = Product::factory()->auction()->create();
        $winner = User::factory()->create();
        $product->auction->placeBid($winner, 120);
        $this->actingAs($winner)->post("/auctions/{$product->auction->id}/close-early")->assertForbidden();
        $this->actingAs($product->user)->post("/auctions/{$product->auction->id}/close-early")->assertSessionHas('success');
        $this->assertSame($winner->id, $product->refresh()->auction->winner_id);
        $this->assertSame('sold', $product->status);
    }

    public function test_buyer_picks_a_courier_and_the_order_is_delivered(): void
    {
        $product = Product::factory()->create();
        $buyer = User::factory()->create();
        $courier = User::factory()->delivery()->create(['name' => 'ديليفري معتمد', 'phone' => '0597777777']);
        User::factory()->delivery(verified: false)->create(['name' => 'ديليفري غير معتمد']);
        $url = "/products/{$product->slug}/delivery";
        $form = ['delivery_provider_id' => $courier->deliveryProvider->id, 'phone' => '0598888888', 'address' => 'خان يونس وسط البلد'];

        $this->actingAs($buyer)->get("/products/{$product->slug}")->assertSee('اطلب توصيل');
        $this->get($url)->assertOk()->assertSee('ديليفري معتمد')->assertDontSee('ديليفري غير معتمد');
        $this->post($url, $form)->assertRedirect(route('delivery.requests'));
        $this->post($url, $form)->assertSessionHas('error');
        $this->assertSame(1, DeliveryRequest::count());
        $request = DeliveryRequest::first();
        $this->assertEquals(15, $request->price);
        $this->get('/my-delivery-requests')->assertDontSee('0597777777');

        $this->actingAs(User::factory()->delivery()->create())->post("/delivery-requests/{$request->id}/answer", ['status' => 'accepted'])->assertForbidden();
        $this->actingAs($courier)->get('/delivery/jobs')->assertOk()->assertSee('خان يونس وسط البلد')->assertDontSee('0598888888');
        $this->post("/delivery-requests/{$request->id}/answer", ['status' => 'delivered'])->assertSessionHas('error');
        $this->post("/delivery-requests/{$request->id}/answer", ['status' => 'accepted'])->assertSessionHas('success');
        $this->get('/delivery/jobs')->assertSee('0598888888');

        $this->actingAs($buyer)->get('/my-delivery-requests')->assertSee('0597777777');
        $this->post("/delivery-requests/{$request->id}/cancel")->assertSessionHas('error');
        $this->actingAs($courier)->post("/delivery-requests/{$request->id}/answer", ['status' => 'delivered']);
        $this->assertSame('delivered', $request->refresh()->status);
    }

    public function test_unapproved_or_unavailable_courier_cannot_be_chosen(): void
    {
        $product = Product::factory()->create();
        $courier = User::factory()->delivery(verified: false)->create();
        $form = ['delivery_provider_id' => $courier->deliveryProvider->id, 'phone' => '0598888888', 'address' => 'غزة الرمال'];
        $this->actingAs(User::factory()->create())->post("/products/{$product->slug}/delivery", $form)->assertSessionHas('error');
        $this->actingAs($product->user)->get("/products/{$product->slug}/delivery")->assertNotFound();
        $this->assertSame(0, DeliveryRequest::count());
    }

    public function test_admin_reviews_couriers_and_rejected_one_can_reapply(): void
    {
        $courier = User::factory()->delivery(verified: false)->create();
        $provider = $courier->deliveryProvider;
        $admin = User::factory()->admin(['delivery'])->create();
        $this->actingAs($admin)->post("/admin/providers/{$provider->id}/reject", ['rejection_reason' => 'رقم خاطئ']);
        $this->assertSame('rejected', $provider->refresh()->state());
        $this->actingAs($courier)->put('/delivery/profile', ['vehicle_type' => 'عربة', 'areas' => ['رفح'], 'delivery_price' => 9, 'is_available' => 1]);
        $this->assertSame('pending', $provider->refresh()->state());
        $this->actingAs($admin)->post("/admin/providers/{$provider->id}/approve");
        $this->assertSame('approved', $provider->refresh()->state());
    }

    public function test_all_signed_in_pages_render_with_data(): void
    {
        $product = Product::factory()->auction()->create();
        $buyer = User::factory()->create();
        $product->auction->placeBid($buyer, 130);
        $courier = User::factory()->delivery()->create();
        $courier->deliveryProvider->offers()->create(['product_id' => $product->id, 'price' => 10, 'status' => 'pending', 'seller_seen' => false]);

        $this->actingAs($product->user);
        foreach (['/', '/products/create', '/my-products', '/seller-bids', '/seller-delivery-offers', '/profile', "/products/{$product->slug}"] as $url) {
            $this->get($url)->assertOk();
        }
        $this->actingAs($courier);
        foreach (['/', '/delivery/jobs', '/my-delivery-offers', "/products/{$product->slug}", '/profile'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->actingAs(User::factory()->owner()->create());
        Product::factory()->create(['status' => 'pending']);
        foreach (['/admin', '/admin/products', '/admin/products/pending', '/admin/providers', '/admin/ads', '/admin/admins'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_search_words_ignore_the_arabic_article_and_operators(): void
    {
        $this->assertSame('+(لابتوب* اللابتوب*) +(dell* الdell*)', \App\Models\Product::searchWords('اللابتوب "-dell* في'));
        $this->assertSame('', \App\Models\Product::searchWords('تي'));
    }
}
