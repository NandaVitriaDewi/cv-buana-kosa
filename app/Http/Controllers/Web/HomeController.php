<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GalleryService;
use App\Services\SectorService;
use App\Services\SettingService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private SectorService $sectorService,
        private GalleryService $galleryService,
        private SettingService $settingService,
    ) {}

    public function index(): View
    {
        return view('web.home', [
            ...$this->settingService->content('home'), // $hero, $features, $about, $solutions, $quality, $stats, $gallery, $cta
            'sectors' => $this->sectorService->featured(30),
            'galleries' => $this->galleryService->latest(30),
        ]);
    }
}
