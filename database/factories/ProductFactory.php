<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => fn () => Category::first()?->id ?? Category::create(['name_ar' => 'أخرى', 'slug' => 'other'])->id,
            'title' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'condition' => 'used_good',
            'price' => 100,
            'sale_type' => 'fixed',
            'location' => 'الرمال',
            'city' => 'Gaza',
            'contact_phone' => '0590000001',
            'status' => 'approved',
        ];
    }

    public function auction(): static
    {
        return $this->state(['sale_type' => 'auction'])->afterCreating(fn ($product) => $product->auction()->create([
            'start_price' => 100, 'current_price' => 100, 'min_increment' => 10,
            'start_time' => now(), 'end_time' => now()->addDays(3), 'status' => 'active',
        ]));
    }
}
