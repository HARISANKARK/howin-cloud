<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ActivityLog extends Model
{
    use HasFactory;

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $from   = $filters['from'] ?? null;
        $to     = $filters['to'] ?? null;
        
        // Filter date range only when BOTH from & to are present and valid
        $query->when($from && $to, function ($query) use ($from, $to) {
            return $query->whereBetween('activity_logs.created_at', [
                $from . ' 00:00:00',
                $to   . ' 23:59:59'
            ]);
        });
    
        return $query;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
