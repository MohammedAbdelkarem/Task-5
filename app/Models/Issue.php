<?php

namespace App\Models;

use App\Casts\DueWindow;
use App\Enums\PriorityEnum;
use App\Enums\StatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'code',
        'due_window',
        'project_id',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusEnum::class,
            'priority' => PriorityEnum::class,
            'due_window' => DueWindow::class,
        ];
    }

    /**
     * Mutator: Convert code to uppercase when setting
     */
    protected function code(): Attribute
    {
        return Attribute::make(
            get: fn($value) => strtoupper($value),
            set: fn($value) => strtoupper($value),
        );
    }

    /**
     * Accessor: Format title with code prefix
     */
    protected function formattedTitle(): Attribute
    {
        return Attribute::make(
            get: fn() => "[{$this->code}] {$this->title}",
        );
    }

    /**
     * Get the project that owns the issue
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the user (reporter) that owns the issue
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all comments for the issue
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Get all labels for the issue
     */
    public function labels(): HasMany
    {
        return $this->hasMany(Label::class);
    }

    /**
     * Scope: Get only open issues
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', StatusEnum::OPEN);
    }

    /**
     * Scope: Get only urgent issues
     */
    public function scopeUrgent(Builder $query): Builder
    {
        return $query->where('priority', PriorityEnum::URGENT);
    }

    /**
     * Scope: Get only resolved issues
     */
    public function scopeResolved(Builder $query): Builder
    {
        return $query->where('status', StatusEnum::RESOLVED);
    }

    /**
     * Scope: Get issues by project
     */
    public function scopeByProject(Builder $query, int $projectId): Builder
    {
        return $query->where('project_id', $projectId);
    }

    /**
     * Scope: Get issues by user
     */
    public function scopeByUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }
}
