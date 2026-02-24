<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpClient\HttpClient;
use \Illuminate\Support\Facades\Response;


class CoreController extends Controller
{
    public static function getImageUrl($path)
    {
        return Str::startsWith($path, 'http') ? $path : Storage::url($path);
    }

    public function fileManager()
    {
        return view('file-manager.index');
    }

    public function imgUpload(Request $request)
    {
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('img/uploads', 'public');

            $url = Storage::url($path); // hasilnya /storage/uploads/abc.png

            return response()->json(['url' => $url]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }

    public static function convertBase64Images(string $markdown): string
    {
        $pattern = '/!\[([^\]]*)\]\((data:image\/[^)]+)\)/';
        $offset = 0;
        $result = '';

        while (preg_match($pattern, $markdown, $matches, PREG_OFFSET_CAPTURE, $offset)) {
            $fullMatch = $matches[0][0];
            $start = $matches[0][1];

            $altText = $matches[1][0];
            $dataUri = $matches[2][0];

            // Tambahkan teks sebelum match
            $result .= substr($markdown, $offset, $start - $offset);

            // Proses image base64
            if (preg_match('/^data:image\/(\w+);base64,(.+)$/s', $dataUri, $imageParts)) {
                $extension = $imageParts[1];
                $base64Data = $imageParts[2];

                $imageData = base64_decode($base64Data);
                if ($imageData !== false) {
                    $filename = Str::uuid() . '.' . $extension;
                    Storage::put("img/uploads/$filename", $imageData, 'public');

                    $url = Storage::url("img/uploads/$filename");
                    $result .= "![{$altText}]($url)";
                } else {
                    $result .= $fullMatch; // jika gagal decode, kembalikan apa adanya
                }
            } else {
                $result .= $fullMatch; // tidak cocok format data URI
            }

            $offset = $start + strlen($fullMatch);
        }

        // Tambahkan sisa markdown
        $result .= substr($markdown, $offset);

        return $result;
    }

    public function getrandomVideo() 
    {
        $url = 'https://www.youtube.com/@c0del1ar/videos';
        $client = HttpClient::create();
        $response = $client->request('GET', $url);

        if ($response->getStatusCode() !== 200) {
            return response('Unable to fetch video', 500)->header('Content-Type', 'text/plain');
        }

        $html = $response->getContent();

        preg_match_all('/"watchEndpoint"\:\{"videoId":"(.*?)"\,/', $html, $matches);

        if (isset($matches[1]) && count($matches[1]) > 0) {
            $randomVideoId = $matches[1][array_rand($matches[1])];
            return response($randomVideoId, 200)->header('Content-Type', 'text/plain');
        } else {
            return response('No video found', 404)->header('Content-Type', 'text/plain');
        }
    }

    public function certificate($filename) {
        $path = storage_path("app/public/img/certificate/" . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        return Response::file($path);
    }
}
