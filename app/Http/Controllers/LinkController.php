<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use App\Http\Requests\LinkRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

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

        $data_scrapp = $this->getUrlData($links);

        dd($data_scrapp);
    }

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

    private function getCleanUrlLine(array $data): array
    {
        foreach($data as $k => $url) {
            if(!filter_var($url, \FILTER_VALIDATE_URL)){
                unset($data[$k]);
            }
        }

        return $data;
    }

    private function getUrlData($urls)
    {
        $results = [];
        foreach($urls as $url) {
            try {
                $response = Http::get($url);
                $html = $response->body();

                // Extraire le texte du HTML
                $text = strip_tags($html);

                $results[] = [
                    'url' => $url,
                    'text' => $text,
                ];
            } catch (\Exception $e) {
                $results[] = [
                    'url' => $url,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
        
    }
}
