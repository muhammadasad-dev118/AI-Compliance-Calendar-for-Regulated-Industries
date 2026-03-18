<?php

namespace Database\Factories\Tenant;

use App\Models\Tenant\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

class DriverFactory extends Factory
{
    protected $model = Driver::class;

    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'license_number' => fake()->bothify('??######'),
            'license_expiry' => fake()->dateTimeBetween('now', '+2 years'),
            'status' => fake()->randomElement(['active', 'active', 'active', 'inactive', 'suspended']),
        ];
    }
}
