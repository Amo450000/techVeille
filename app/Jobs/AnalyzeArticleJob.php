<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Support\Str;
use App\Services\OllamaService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class AnalyzeArticleJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 180; // 3 minutes
    public $tries = 2;

    protected string $url;
    protected string $content;

    /**
     * Create a new job instance.
     */
    public function __construct(string $url, string $content)
    {
        $this->url = $url;
        $this->content = $content;

        
    }

    /**
     * Execute the job.
     */
    public function handle(OllamaService $ollama): void
    {

        if (Post::where('url', $this->url)->exists()) {
            Log::info('Article already exists, skipped', [
                'url' => $this->url,
            ]);
        
            return;
        }
        
        $text = Str::limit($this->content, 8000);
        $prompt = view('prompts.scientific_summary', [
            'content' => $text
        ])->render();



        
        $result = $ollama->generate($prompt);
        if (!$result) {
            Log::error('Empty response from Ollama', [
                'url' => $this->url,
            ]);
            return;
        }

        $json = json_decode($result, true);

        if (json_last_error() !== \JSON_ERROR_NONE) {
            Log::warning('JSON decode failed', [
                'url' => $this->url,
                'error' => json_last_error_msg(),
                'response' => Str::limit($result, 500),
            ]);
            return;
        }
        
        if($json) {
            Post::create([
                'title' => $json['title'] ?? 'Titre non disponible',
                'url' => $this->url,
                'autors' => $json['authors'] ?? 'Inedit',
                'content' => $this->content,
                'summary' => $json['summary'] ?? 'Pas de résumé',
                'source' => $json['source'] ?? 'Inédit',
                'pub_date' => $json['publication_date'] ?? "1000-01-01 00:00:00",
            ]);

            Log::info('Article analyzed successfully', [
                'url' => $this->url,
                'title' => $json['title'] ?? null,
            ]);
        }
    }
}
