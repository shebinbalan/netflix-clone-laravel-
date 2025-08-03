<?php

namespace App\Http\Controllers;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $videos = Video::latest()->get();

        return response()
            ->view('sitemap', compact('videos'))
            ->header('Content-Type', 'application/xml');
    }
}
