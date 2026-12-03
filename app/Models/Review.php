<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'client_name',
        'service',
        'rating',
        'comment',
        'reviewed_at',
        'is_published',
    ];

    protected $casts = [
        'rating'       => 'integer',
        'is_published' => 'boolean',
        'reviewed_at'  => 'date:Y-m-d',
    ];

    /** Only reviews that should appear on the public website. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /** Newest first (falls back to creation order when no review date is set). */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('reviewed_at')->orderByDesc('id');
    }
}