<?php

namespace App\Http\Controllers;
use Throwable;
use Illuminate\Bus\Batch;
use App\Jobs\ProcessArticleJob;
use Illuminate\Http\UploadedFile;
use App\Http\Requests\LinkRequest;
use Illuminate\Support\Facades\Bus;
use App\Http\Controllers\Controller;

class LinkController extends Controller
{


    public function index()
    {
        return view('upload.index');
    }

    public function upload(LinkRequest $request)
    {
        /**
         * @var UploadedFile
         */
        $file = $request->validated('links_file');
        $content = $file->getContent();

        $links = $this->getCleanUrlLine($this->getCleanDataLine($content));
        
        $jobs = [];

        foreach ($links as $url) {
            $jobs[] = new ProcessArticleJob($url);
        }

        $batch = Bus::batch($jobs)
            ->name('Article Processing')
            ->dispatch();

        return redirect()->route('batch.progress', ['id' => $batch->id]);

    }

    /**
     * Get file data line by line and apply trim() function
     *
     * @param string $data
     * @return array
     */
    private function getCleanDataLine(string $data) :array
    {
        $content = [];
        $data = nl2br($data);
        $content = explode('<br />', $data);
        
        foreach($content as $k => $line) {
            
            if(trim($line) === "") {
                unset($content[$k]);
            }else{
                $content[$k] = trim($line);
            }
        }

        return $content;
    }

    /**
     * check the goods url and destroy the fakes
     *
     * @param array $data
     * @return array
     */
    private function getCleanUrlLine(array $data): array
    {
        foreach($data as $k => $url) {
            if(!filter_var($url, \FILTER_VALIDATE_URL)){
                unset($data[$k]);
            }
        }

        return $data;
    }

    /*
    private function getUrlData(array $urls) : array
    {
        $results = [];
        //dd($urls);
        foreach($urls as $url) {
            try {
                dump($url);
                $response = Http::withoutVerifying()->get($url);
                $html = $response->body();

                $html = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $html);
                $html = preg_replace('#<style(.*?)>(.*?)</style>#is', '', $html);

                // Extraire le texte du HTML
                $text = strip_tags($html);

                $text = html_entity_decode($text);
                $text = preg_replace('/\s+/', ' ', $text);
                $text = trim($text);
                dump($text);
                if($text) {
                    $results[] = [
                        'url' => $url,
                        'content' => $text,
                    ];
                }

            } catch (\Exception $e) {
                dump($e);
                continue;
            }
        }

        return $results;
        
    }


    private function executeAiPrompt(string $content)
    {
        $prompt = view('prompts.scientific_summary', [
            'content' => $content
        ])->render();

        $response = $this->ollama->generate($prompt);

        return json_decode($response, true);

    }*/
}
