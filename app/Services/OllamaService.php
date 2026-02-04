<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OllamaService
{
    public function generate(string $prompt): string
    {
        $response = Http::post(
            config('services.ollama.url') . '/api/generate',
            [
                'model' => 'llama3',
                'prompt' => $prompt,
                'stream' => false,
            ]
        );

        return $response->json('response') ?? '';
    }
}

?>