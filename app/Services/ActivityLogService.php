<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ActivityLogService
{
    public function latest(int $limit = 10): Collection
    {
        return ActivityLog::with(['user', 'subject'])
            ->latest()
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return ActivityLog::with(['user', 'subject'])
            ->latest()
            ->latest('id')
            ->paginate($perPage);
    }

    public function count(): int
    {
        return ActivityLog::count();
    }

    public function deleteOlderThan(?int $days = null): int
    {
        $days = $days ?? config('admin.log_retention_days', 30);

        return ActivityLog::where('created_at', '<', now()->subDays($days))->delete();
    }
}
