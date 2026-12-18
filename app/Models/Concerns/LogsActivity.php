<?php

namespace App\Models\Concerns;

use App\Enums\ActivityAction;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(fn (Model $model) => ActivityLog::record(ActivityAction::Created, $model));
        static::updated(fn (Model $model) => ActivityLog::record(ActivityAction::Updated, $model, $model->getChanges()));
        static::deleted(fn (Model $model) => ActivityLog::record(ActivityAction::Deleted, $model));
    }
}
