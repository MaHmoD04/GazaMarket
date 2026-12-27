<?php

namespace Tests\Feature;

use App\Models\Auction;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_data_can_be_renewed_and_removed_without_touching_real_products(): void
    {
        // مجلد عام مؤقت، حتى لا يلمس الاختبار صور الموقع
        $this->app->usePublicPath(sys_get_temp_dir().'/market-demo-test');
        $real = Product::factory()->create();

        $this->artisan('market:demo')->assertSuccessful();
        $this->artisan('market:demo')->assertSuccessful();
        $this->assertSame(18, Product::count());
        $this->assertSame(6, Auction::live()->count());
        Auction::all()->each(fn ($a) => $this->assertEquals($a->bids()->max('amount') ?? $a->start_price, $a->current_price));

        $this->artisan('market:demo', ['--remove' => true])->assertSuccessful();
        $this->assertSame([$real->id], Product::pluck('id')->all());
        $this->assertSame(0, User::where('email', 'like', '%@demo.test')->count());
    }
}
