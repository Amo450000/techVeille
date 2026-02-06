<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use App\Services\GoogleService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessArticleJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    public $timeout = 400;
    public $tries = 0;

    protected string $url;

    public function __construct(string $url)
    {
        $this->url = $url;
    }

    public function handle(GoogleService $google)
    {
        try {

            /*
            |----------------------------------
            | 1. SCRAP
            |----------------------------------
            */
            $response = Http::withoutVerifying()->get($this->url);
            $html = $response->body();

            $html = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $html);
            $html = preg_replace('#<style(.*?)>(.*?)</style>#is', '', $html);

            $text = strip_tags($html);
            $text = html_entity_decode($text);
            $text = preg_replace('/\s+/', ' ', $text);
            $text = trim($text);

            if (!$text) {
                Log::warning("Empty text", ['url'=>$this->url]);
                return;
            }

            /*
            |----------------------------------
            | 2. AI
            |----------------------------------
            */
            //$textLimited = Str::limit($text, 8000);
            $textLimited = mb_substr($text, 0, 8000);
            //$textLimited = $text;

            $prompt = view('prompts.scientific_summary', [
                'content' => $textLimited
            ])->render();

            $result = $google->generate($prompt);
            
            //$resultClean = preg_replace('/^```json\s*/', '', $result);
            //$resultClean = preg_replace('/```$/', '', $resultClean);
            //$resultClean = trim($resultClean);
            
            Log::info('GOOGLE RAW', [
                'url' => $this->url,
                'response' => Str::limit($result, 4000)
            ]);

            if (!$result) {
                Log::warning("Empty google response", ['url'=>$this->url]);
                return;
            }

            //Log::info('OLLAMA RAW', ['data' => $result]);

            $json = json_decode($result, true);

            if (json_last_error() !== \JSON_ERROR_NONE) {
                Log::warning("JSON error", ['url'=>$this->url]);
                return;
            }

            /*
            |----------------------------------
            | 3. SAVE
            |----------------------------------
            */
            
            Post::create([
                'title' => $json['title'] ?? 'Titre non disponible',
                'url' => $this->url,
                'autors' => $json['authors'] ?? 'Inedit',
                'content' => $text,
                'summary' => $json['summary'] ?? '',
                'source' => $json['source'] ?? '',
                'pub_date' => $json['publication_date'] ?? "1000-01-01 00:00:00",
            ]);

            Log::info('Article processed', [
                'url' => $this->url
            ]);

        } catch (\Exception $e) {
            Log::error("ProcessArticleJob error", [
                'url' => $this->url,
                'message' => $e->getMessage()
            ]);
        }
    }
}
