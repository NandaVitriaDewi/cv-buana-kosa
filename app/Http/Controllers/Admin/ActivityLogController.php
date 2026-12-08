<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class ActivityLogController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService) {}

    public function index(): View
    {
        return view('admin.activities.index', [
            'logs' => $this->activityLogService->paginate(),
            'retentionDays' => config('admin.log_retention_days', 30),
        ]);
    }

    public function destroyOld(): RedirectResponse
    {
        $days = config('admin.log_retention_days', 30);

        try {
            $deletedCount = $this->activityLogService->deleteOlderThan($days);
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal membersihkan log lama.');
        }

        return back()->with('success', "Berhasil menghapus {$deletedCount} log yang lebih tua dari {$days} hari.");
    }
}
