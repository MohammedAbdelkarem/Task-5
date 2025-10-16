<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ProjectService
 */
class ProjectService extends MainService
{
    protected function model(): string
    {
        return Project::class;
    }

    /**
     * Get all projects with issues count
     */
    public function getAllWithIssuesCount(): Collection
    {
        return Project::withCount('issues')->get();
    }

    /**
     * Get project with open issues
     */
    public function getProjectWithOpenIssues(int $projectId): ?Project
    {
        return Project::with(['issues' => function ($query) {
            $query->where('status', 'open');
        }])->find($projectId);
    }

    /**
     * Get projects with completed issues count
     */
    public function getProjectsWithCompletedIssuesCount(): Collection
    {
        return Project::withCount(['issues' => function ($query) {
            $query->where('status', 'resolved');
        }])->get();
    }
}

