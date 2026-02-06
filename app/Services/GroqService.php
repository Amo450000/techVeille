<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class GroqService
{
    public function generate(string $prompt): string
    {
        try {
            $response = Http::withToken(config('services.groq.key'))
            ->timeout(120)
            ->post(config('services.groq.url'), [
                    'model' => config('services.groq.model'),
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.7,
                ]);

            if (!$response->successful()) {
                
                Log::error('Groq HTTP error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);

                return '';
            }

            return $response->json('choices.0.message.content') ?? 'Réponse vide.';

        } catch (\Throwable $e) {
            
            Log::error('Groq exception', [
                'message' => $e->getMessage(),
            ]);

            return '';
        }
    }
}

?>