<?php

namespace App\Http\Controllers;

use App\Services\PortfolioSitemap;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(PortfolioSitemap $sitemap): Response
    {
        return response()->view('sitemap', ['urls' => $sitemap->urls()], 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
