<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use App\Services\CommonServices;

class BaseModel extends Model
{
    use HasFactory;
    protected static $fk = [];

    // ---------------------------------------------------
    // Simple FK + Custom FK converter for all models
    // ---------------------------------------------------
    public function mapFk($data)
    {
        foreach (static::$fk as $field => $config) {

            if (!isset($data[$field])) continue;

            [$model, $column, $label] = $config;


            // ---------------------------
            // Normal FK (model::find)
            // ---------------------------
            $value = optional($model::find($data[$field]))->$column ?? 'Unknown';

            $data[$label] = $value;

            unset($data[$field]);
        }

        // ---------------------------------------------------
        // Simple field mapping (like type → Income/Expense)
        // ---------------------------------------------------
        if (property_exists($this, 'fieldMap')) {
            foreach (static::$fieldMap as $field => $map) {
                if (isset($data[$field]) && isset($map[$data[$field]])) {
                    $data[$field] = $map[$data[$field]];
                }
            }
        }

        return $data;
    }

    // ---------------------------------------------------
    // Auto-log all model events
    // ---------------------------------------------------
    protected static function booted()
    {
        static::created(function ($model) {
            $data = $model->mapFk($model->toArray());
            app(CommonServices::class)->activityLog(
                'Create', class_basename($model), 'Record created', $data
            );
        });

        static::updated(function ($model) {
            $old = $model->mapFk($model->getOriginal());
            $new = $model->mapFk($model->getChanges());
            app(CommonServices::class)->activityLog(
                'Update', class_basename($model), 'Record updated',
                ['old' => $old, 'new' => $new]
            );
        });

        static::deleted(function ($model) {
            $data = $model->mapFk($model->toArray());
            app(CommonServices::class)->activityLog(
                'Delete', class_basename($model), 'Record deleted', $data
            );
        });
    }
}
