<?php

namespace App\Jobs;

use App\Models\Document;
use App\Services\OpenAIService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessDocumentAI implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public Document $document)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(OpenAIService $aiService): void
    {
        $this->document->update(['ai_processing_status' => 'processing']);

        Log::info("Starting AI analysis for document: {$this->document->id}");

        $result = $aiService->analyzeDocument($this->document->file_path);

        if (isset($result['error'])) {
            $this->document->update([
                'ai_processing_status' => 'failed',
                'ai_metadata' => ['error' => $result['error']],
            ]);
            return;
        }

        $this->document->update([
            'ai_processing_status' => 'completed',
            'ai_metadata' => $result,
        ]);

        Log::info("AI analysis completed for document: {$this->document->id}");
    }
}
