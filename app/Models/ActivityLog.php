<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'model_type',
        'model_id',
        'action',
        'old_data',
        'new_data',
        'changes',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'old_data' => 'array',
            'new_data' => 'array',
            'changes' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function log(string $action, Model $model, ?array $old = null, ?array $new = null, ?array $changesOverride = null): void
    {
        $changes = $changesOverride;
        if ($changes === null && $action === 'updated' && $old && $new) {
            $changes = [];
            foreach ($new as $key => $value) {
                $oldValue = $old[$key] ?? null;
                if ($oldValue !== $value) {
                    $changes[$key] = [
                        'old' => $oldValue,
                        'new' => $value,
                    ];
                }
            }

            if (empty($changes)) {
                $changes = null;
            }
        }

        self::create([
            'user_id' => filament()->auth()->id(),
            'model_type' => get_class($model),
            'model_id' => $model->getKey(),
            'action' => $action,
            'old_data' => $old,
            'new_data' => $new ?? $model->toArray(),
            'changes' => $changes,
            'created_at' => now(),
        ]);
    }

    public function getModelLabelAttribute(): string
    {
        return class_basename($this->model_type);
    }
}
