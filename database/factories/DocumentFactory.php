<?php

namespace Database\Factories;

use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'file_path' => 'compliance-documents/dummy.pdf',
            'category' => fake()->randomElement(['insurance', 'permit', 'registration', 'driver_license', 'other']),
            'tags' => fake()->words(3),
            'ai_processing_status' => fake()->randomElement(['completed', 'completed', 'processing', 'failed']),
            'ai_metadata' => [
                'policy_number' => fake()->bothify('POL-#######'),
                'expiry_date' => fake()->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
                'document_type' => 'Standard',
                'confidence_score' => fake()->randomFloat(2, 0.8, 0.99),
            ],
            'expiry_date' => fake()->dateTimeBetween('-1 month', '+1 year'),
            'status' => fake()->randomElement(['valid', 'valid', 'expired', 'pending']),
        ];
    }
}
