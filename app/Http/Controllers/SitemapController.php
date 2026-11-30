<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $lastChange = Unit::max('updated_at');

        $urls = collect([
            ['loc' => route('home'), 'lastmod' => $lastChange ? Carbon::parse($lastChange) : now()],
        ]);

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'text/xml');
    }
}
