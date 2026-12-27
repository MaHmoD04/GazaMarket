<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->regexify('[a-z]{8}'),
            'phone' => '0590000000',
            'role' => 'user',
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(array $permissions = []): static
    {
        return $this->state(['role' => 'admin', 'permissions' => $permissions]);
    }

    public function owner(): static
    {
        return $this->state(['role' => 'admin', 'is_owner' => true]);
    }

    public function delivery(bool $verified = true): static
    {
        return $this->state(['role' => 'delivery'])->afterCreating(fn ($user) => $user->deliveryProvider()->create([
            'vehicle_type' => 'سيارة', 'coverage_areas' => ['Gaza'], 'delivery_price' => 15,
            'is_verified' => $verified, 'is_available' => true,
        ]));
    }
}
