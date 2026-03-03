<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    protected static function booted()
    {
        parent::booted();
        
        // Show only own tasks for worker
        static::addGlobalScope('worker_tasks', function ($query) {
            if (auth()->check() && auth()->user()->hasRole('worker')) {
                $query->where('created_by', auth()->id());
            }
        });
    }

    protected static $fk = [
        'created_by'         => [\App\Models\User::class, 'name', 'User'],
    ];

    protected static $fieldMap = [ 
        'status' => [
            1 => 'Pending', 
            2 => 'Completed' 
        ]
    ];

    public function scopeFilter(Builder $query,array $filters) : Builder
    {
        return $query->when(
            $filters['status'] ?? false,
            function ($query, $value) {
                return $query->where('tasks.status','=', $value);
            }
        )->when(
            !empty($filters['from']) && !empty($filters['to']),
            function ($query) use ($filters) {
                $query->whereBetween('tasks.due_date', [$filters['from'], $filters['to']]);
            }
        );
    }
}
