<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

trait LogsActivity
{
    /**
     * Boot the trait and attach Eloquent event listeners.
     */
    public static function bootLogsActivity(): void
    {
        static::created(function (Model $model) {
            AuditLog::record('created', $model, [], $model->getAttributes());
        });

        static::updated(function (Model $model) {
            $changes = $model->getChanges();
            $previous = array_intersect_key($model->getOriginal(), $changes);

            AuditLog::record('updated', $model, $previous, $changes);
        });

        static::deleted(function (Model $model) {
            AuditLog::record('deleted', $model, $model->getOriginal(), []);
        });
    }
}