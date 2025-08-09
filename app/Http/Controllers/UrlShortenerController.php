<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Str;

class UrlShortenerController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function store(Request $request)
    {
        $request->validate(['url' => 'required|url']);

        $code = Str::random(6);

        $shortUrl = ShortUrl::create([
            'original_url' => $request->url,
            'short_code' => $code
        ]);

        return view('result', ['shortUrl' => url($code)]);
    }

    public function redirect($code)
    {
        $shortUrl = ShortUrl::where('short_code', $code)->firstOrFail();

        $shortUrl->increment('visits');

        return redirect($shortUrl->original_url);
    }

    public function admin()
    {
        $urls = ShortUrl::latest()->get();
        return view('admin', compact('urls'));
    }
}



