<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __construct(private SettingService $settingService) {}

    public function index(): View
    {
        // $hero, $mission, $vision, $history, $cta
        return view('web.about', $this->settingService->content('about'));
    }
}
