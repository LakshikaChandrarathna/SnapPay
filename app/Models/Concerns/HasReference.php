<?php

namespace App\Models\Concerns;

/**
 * Auto-generates a human readable reference (e.g. SL-00012) after a record is created.
 * The model must define: const REF_PREFIX = 'SL';
 */
trait HasReference
{
    protected static function bootHasReference(): void
    {
        static::created(function ($model) {
            if (empty($model->reference)) {
                $model->reference = static::REF_PREFIX . '-' . str_pad((string) $model->id, 5, '0', STR_PAD_LEFT);
                $model->saveQuietly();
            }
        });
    }
}
