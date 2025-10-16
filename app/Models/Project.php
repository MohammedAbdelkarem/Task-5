<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
    ];

    /**
     * Get all issues for the project
     */
    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class);
    }

    /**
     * Get open issues count
     */
    public function openIssuesCount(): int
    {
        return $this->issues()->where('status', 'open')->count();
    }

    /**
     * Get completed issues count
     */
    public function completedIssuesCount(): int
    {
        return $this->issues()->where('status', 'resolved')->count();
    }
}
