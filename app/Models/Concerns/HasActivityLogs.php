<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;

trait HasActivityLogs
{
    public static function bootHasActivityLogs(): void
    {
        static::created(function ($model) {
            ActivityLog::log('created', $model, null, $model->withoutLogsData());
        });

        static::updated(function ($model) {
            $excluded = array_merge(
                ['created_at', 'updated_at'],
                method_exists($model, 'getExcludedActivityLogFields')
                    ? $model->getExcludedActivityLogFields()
                    : [],
            );

            $dirty = $model->getDirty();
            $onlyExcluded = ! empty($dirty)
                && empty(array_diff_key($dirty, array_flip($excluded)));

            $changesOverride = null;
            if ($onlyExcluded) {
                $changedKeys = array_keys($dirty);
                $changesOverride = [];
                foreach ($changedKeys as $key) {
                    $changesOverride[$key] = ['old' => '••••••', 'new' => '••••••'];
                }
            }

            ActivityLog::log(
                'updated',
                $model,
                $model->withoutLogsData($model->getOriginal()),
                $model->withoutLogsData($model->toArray()),
                $changesOverride,
            );
        });

        static::deleted(function ($model) {
            ActivityLog::log('deleted', $model, $model->withoutLogsData($model->toArray()));
        });
    }

    public function withoutLogsData(?array $data = null): ?array
    {
        if ($data === null) {
            return null;
        }

        $excluded = array_merge(
            ['created_at', 'updated_at'],
            method_exists($this, 'getExcludedActivityLogFields')
                ? $this->getExcludedActivityLogFields()
                : [],
        );

        return array_diff_key($data, array_flip($excluded));
    }
}
