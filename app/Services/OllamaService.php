<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class OllamaService
{
    public function generate(string $prompt): string
    {
        try {
            $response = Http::timeout(600)
            ->post(config('services.ollama.url') . '/api/generate', [
                    'model' => 'llama3',
                    'prompt' => $prompt,
                    'stream' => false,
                    'options' => [
                        'temperature' => 0.1,
                        'num_ctx' => 2048,
                        'top_p' => 0.8,
                        'num_predict' => 100,
                    ],
                ]);

            if (!$response->successful()) {
                
                Log::error('Ollama HTTP error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);

                return '';
            }

            return $response->body();

        } catch (\Throwable $e) {
            
            Log::error('Ollama exception', [
                'message' => $e->getMessage(),
            ]);

            return '';
        }
    }
}

?>