<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GalleryService;
use App\Services\SettingService;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(
        private GalleryService $galleryService,
        private SettingService $settingService,
    ) {}

    public function index(): View
    {
        return view('web.galleries.index', [
            ...$this->settingService->content('gallery'), // $hero, $intro, $cta
            'galleries' => $this->galleryService->paginatePublic(),
        ]);
    }
}
