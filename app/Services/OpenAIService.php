<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OpenAIService
{
    protected string $apiKey;
    protected string $model = 'gpt-4o';

    public function __construct()
    {
        $this->apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY', '');
    }

    /**
     * Analyze a document using OpenAI Vision API.
     */
    public function analyzeDocument(string $filePath): array
    {
        if (empty($this->apiKey)) {
            Log::warning('OpenAI API key is missing. Skipping AI analysis.');
            return $this->getMockResponse();
        }

        try {
            $base64Image = base64_encode(Storage::disk('local')->get($filePath));
            $mimeType = Storage::disk('local')->mimeType($filePath);

            $response = Http::withToken($this->apiKey)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => [
                                [
                                    'type' => 'text',
                                    'text' => "Analyze this document and extract the following fields in JSON format: document_type (insurance, permit, registration, driver_license), policy_number, expiry_date (YYYY-MM-DD), issuer_name, and a brief summary.",
                                ],
                                [
                                    'type' => 'image_url',
                                    'image_url' => [
                                        'url' => "data:{$mimeType};base64,{$base64Image}",
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'response_format' => ['type' => 'json_object'],
                ]);

            if ($response->successful()) {
                return json_decode($response->json('choices.0.message.content'), true);
            }

            Log::error('OpenAI API request failed', ['error' => $response->body()]);
            return ['error' => 'API request failed'];

        } catch (\Exception $e) {
            Log::error('Error analyzing document with OpenAI', ['exception' => $e->getMessage()]);
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Fallback mock response for testing when API key is missing.
     */
    protected function getMockResponse(): array
    {
        return [
            'document_type' => 'insurance',
            'policy_number' => 'AI-MOCK-' . rand(1000, 9999),
            'expiry_date' => now()->addYear()->format('Y-m-d'),
            'issuer_name' => 'Mock AI Assurance Co.',
            'summary' => 'This is a mock response because no OpenAI API key was provided.',
        ];
    }
}
