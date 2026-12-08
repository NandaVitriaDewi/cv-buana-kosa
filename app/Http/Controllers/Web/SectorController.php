<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SectorService;
use App\Services\SettingService;
use Illuminate\View\View;

class SectorController extends Controller
{
    public function __construct(
        private SectorService $sectorService,
        private SettingService $settingService,
    ) {}

    public function index(): View
    {
        return view('web.sectors.index', [
            ...$this->settingService->content('services'), // $hero, $intro, $cta, $detail
            'sectors' => $this->sectorService->paginateActive(),
        ]);
    }

    public function show(string $slug): View
    {
        $sector = $this->sectorService->findActiveBySlug($slug);

        return view('web.sectors.show', [
            'sector' => $sector,
            'related' => $this->sectorService->related($sector),
            'detail' => $this->settingService->serviceDetail($sector->title),
        ]);
    }
}
