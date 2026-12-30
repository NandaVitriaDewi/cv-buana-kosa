<?php

namespace App\Services;

use Illuminate\Support\Str;

class SeoService
{
    private const DESCRIPTION_LIMIT = 160;

    public function __construct(
        private SettingService $settingService,
        private SectorService $sectorService,
    ) {}

    public function forRoute(string $routeName, array $parameters = []): array
    {
        $company = $this->settingService->company();
        $page = $this->pageForRoute($routeName);
        $title = config("site.pages.{$page}.label", 'Beranda');
        $canonical = url(config("site.pages.{$page}.path", '/'));
        $description = $this->descriptionFor($page);
        $image = $this->settingService->content($page)['hero']['image'] ?? asset('images/logo.png');

        if ($routeName === 'sectors.show' && isset($parameters['slug'])) {
            $sector = $this->sectorService->findActiveBySlug((string) $parameters['slug']);
            $title = $sector->title;
            $description = $sector->summary;
            $canonical = route('sectors.show', $sector->slug);
            $image = asset('storage/'.$sector->image);
        }

        return [
            'title' => $title.' | '.$company['name'],
            'description' => Str::limit((string) $description, self::DESCRIPTION_LIMIT),
            'canonical' => $canonical,
            'image' => $image,
        ];
    }

    public function organizationSchema(): array
    {
        $company = $this->settingService->company();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => url('/'),
            'name' => $company['name'],
            'url' => url('/'),
            'logo' => asset('images/logo.png'),
            'image' => asset('images/logo.png'),
            'telephone' => $company['phone'],
            'email' => $company['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $company['address'],
            ],
        ];
    }

    private function pageForRoute(string $routeName): string
    {
        return match ($routeName) {
            'about' => 'about',
            'sectors.index', 'sectors.show' => 'services',
            'galleries.index' => 'gallery',
            'inquiries.create' => 'contact',
            default => 'home',
        };
    }

    private function descriptionFor(string $page): string
    {
        $sections = $this->settingService->content($page);

        foreach (['hero', 'intro', 'info', 'form'] as $section) {
            if (! empty($sections[$section]['description'])) {
                return (string) $sections[$section]['description'];
            }
        }

        foreach ($sections as $values) {
            if (! empty($values['description'])) {
                return (string) $values['description'];
            }
        }

        return '';
    }
}
