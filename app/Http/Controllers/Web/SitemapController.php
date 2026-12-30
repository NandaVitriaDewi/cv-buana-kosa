<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SectorService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __construct(private SectorService $sectorService) {}

    public function index(): Response
    {
        return response()
            ->view('web.sitemap', ['urls' => $this->urls()])
            ->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        return response(
            "User-agent: *\nAllow: /\n\nSitemap: ".url('/sitemap.xml')."\n",
            200,
            ['Content-Type' => 'text/plain; charset=UTF-8']
        );
    }

    private function urls(): array
    {
        $pages = collect(config('site.pages'))
            ->filter(fn (mixed $page): bool => is_array($page) && isset($page['path']))
            ->map(fn (array $page): array => [
                'loc' => url($page['path']),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ]);

        $sectors = collect($this->sectorService->featured(1000))
            ->map(fn ($sector): array => [
                'loc' => route('sectors.show', $sector->slug),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ]);

        return $pages->concat($sectors)->unique('loc')->values()->all();
    }
}
