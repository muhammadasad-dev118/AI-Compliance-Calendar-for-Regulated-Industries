<?php

namespace Database\Factories;

use App\Models\Truck;
use Illuminate\Database\Eloquent\Factories\Factory;

class TruckFactory extends Factory
{
    protected $model = Truck::class;

    public function definition(): array
    {
        return [
            'unit_number' => fake()->bothify('TRK-####'),
            'vin' => fake()->bothify('#################'),
            'make' => fake()->randomElement(['Freightliner', 'Kenworth', 'Peterbilt', 'Volvo', 'Mack']),
            'model' => fake()->bothify('Model-###'),
            'year' => fake()->year(),
            'license_plate' => fake()->bothify('??-####-??'),
            'status' => fake()->randomElement(['active', 'active', 'inactive', 'maintenance']),
        ];
    }
}
