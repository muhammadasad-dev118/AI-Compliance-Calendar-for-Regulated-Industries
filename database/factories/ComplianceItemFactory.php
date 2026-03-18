<?php

namespace Database\Factories;

use App\Models\ComplianceItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComplianceItemFactory extends Factory
{
    protected $model = ComplianceItem::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Annual DOT Inspection',
                'IFTA Quarterly Return',
                'Insurance Renewal',
                'Driver License Renewal',
                'Medical Certificate Renewal',
                'Drug & Alcohol Testing',
                'Hazmat Registration',
                'UCR Filing',
            ]),
            'type' => fake()->randomElement(['recurring', 'one-time']),
            'frequency' => fake()->randomElement(['annually', 'quarterly', 'one-time']),
            'description' => fake()->paragraph(),
            'required_document_type' => fake()->randomElement(['pdf', 'image', 'any']),
            'category' => fake()->randomElement(['Vehicle', 'Driver', 'Company', 'Insurance']),
        ];
    }
}
