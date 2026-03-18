<?php

namespace Database\Factories;

use App\Models\Alert;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlertFactory extends Factory
{
    protected $model = Alert::class;

    public function definition(): array
    {
        return [
            'due_date' => fake()->dateTimeBetween('-1 month', '+2 months'),
            'status' => fake()->randomElement(['pending', 'pending', 'completed', 'overdue']),
        ];
    }
}
