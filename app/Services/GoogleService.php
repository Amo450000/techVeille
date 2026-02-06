<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class GoogleService
{
    public function generate(string $prompt): string
    {
        try {
            $response = Http::withHeaders([
                "Content-Type" => "application/json"
            ])
            ->timeout(300)
            ->post(config('services.google.url') . '?key=' .config('services.google.key'), [
                    'contents' => [
                        [
                            'parts' =>[
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.2, 
                        'maxOutputTokens' => 60000,
                        'response_mime_type' => 'application/json'
                    ]
                ]);

            if (!$response->successful()) {
                
                Log::error('GOOGLE HTTP error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);

                return '';
            }

            //return $response->json('candidates.0.content.parts.0.text');
            return collect($response->json('candidates.0.content.parts'))
                ->pluck('text')
                ->implode('');

        } catch (\Throwable $e) {
            
            Log::error('GOOGLE exception', [
                'message' => $e->getMessage(),
            ]);

            return '';
        }
    }
}

?>