<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\TextHelper;
use App\Http\Controllers\Controller;
use App\Services\ActivityLogService;
use App\Services\GalleryService;
use App\Services\InquiryService;
use App\Services\SectorService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private GalleryService $galleryService,
        private SectorService $sectorService,
        private InquiryService $inquiryService,
        private ActivityLogService $activityLogService,
    ) {}

    public function index(): View
    {
        return view('admin.dashboard.index', [
            'greeting' => TextHelper::greeting(),
            'galleryCount' => $this->galleryService->count(),
            'sectorCount' => $this->sectorService->count(),
            'activeSectorCount' => $this->sectorService->countActive(),
            'unreadInquiryCount' => $this->inquiryService->countUnread(),
            'inquiryTotal' => $this->inquiryService->count(), // <-- TAMBAHAN INI
            'recentInquiries' => $this->inquiryService->latest(
                config('admin.dashboard_recent_inquiries_limit', 15)
            ),
            'activities' => $this->activityLogService->latest(10),
            'activityTotal' => $this->activityLogService->count(),
        ]);
    }
}
