<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use DOMDocument;
use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Facades\File;

class UrlController extends Controller
{
    public function index()
    {
        return view('test');
    }

    public function analyze(Request $request)
    {
        $url = $request->url;

        try {
            $client = new Client();

            $response = $client->get($url);

            $html = (string) $response->getBody();

            // Parse HTML
            $doc = new DOMDocument();
            @$doc->loadHTML($html);

            $title = $doc->getElementsByTagName("title")->item(0)->nodeValue ?? 'No title';
            
            // Meta description
            $description = '';
            foreach ($doc->getElementsByTagName('meta') as $meta) {
                if ($meta->getAttribute('name') === 'description') {
                    $description = $meta->getAttribute('content');
                }
            }

            // Ensure screenshots directory exists
            $screenshotDir = public_path('screenshots');
            if (!File::exists($screenshotDir)) {
                File::makeDirectory($screenshotDir, 0755, true);
            }

            $screenshotPath = $screenshotDir . '/preview.png';

            // Take screenshot with Browsershot
            Browsershot::url($url)
                ->windowSize(1280, 1080)->fullPage()
                ->save($screenshotPath);

            // Count images & links
            $images = $doc->getElementsByTagName("img")->length;
            $links = $doc->getElementsByTagName("a")->length;

            return view('result', compact('url', 'title', 'description', 'images', 'links'))
                ->with('screenshot', asset('screenshots/preview.png'));
        } 
        catch (\Exception $e) {
            return back()->with('error', 'Could not fetch URL: '.$e->getMessage());
        }
    }
}
