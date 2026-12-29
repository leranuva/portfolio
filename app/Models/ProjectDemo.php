<?php

namespace App\Models;

use App\Services\ProjectDemoPresentation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectDemo extends Model
{
    public const TYPES = ['interactive', 'video', 'gallery', 'external'];

    protected $fillable = [
        'project_id', 'title', 'type', 'description', 'cover', 'screenshots',
        'url', 'video_url', 'instructions', 'features', 'featured',
        'isolated_verified', 'order', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'screenshots' => 'array',
            'featured' => 'boolean',
            'isolated_verified' => 'boolean',
            'order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(fn (self $demo) => ProjectDemoPresentation::validatePublication($demo));
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->whereHas('project', fn (Builder $project) => $project->published());
    }

    public function scopeDisplayOrder(Builder $query): Builder
    {
        return $query->orderByDesc('featured')->orderBy('order')->orderBy('id');
    }
}
