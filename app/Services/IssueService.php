<?php

namespace App\Services;

use App\Models\Issue;
use App\Models\Comment;
use App\Models\Label;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

/**
 * Class IssueService
 */
class IssueService extends MainService
{
    protected function model(): string
    {
        return Issue::class;
    }

    /**
     * Create new issue with transaction
     * This includes creating the issue, adding initial comment, and assigning labels
     */
    public function createIssueWithDetails(array $issueData, ?string $initialComment = null, array $labels = []): Issue
    {
        return $this->transaction(function () use ($issueData, $initialComment, $labels) {
            // Generate unique code if not provided
            if (!isset($issueData['code'])) {
                $issueData['code'] = $this->generateUniqueCode();
            }

            // Create the issue
            $issue = Issue::create($issueData);

            // Add initial comment if provided
            if ($initialComment) {
                Comment::create([
                    'content' => $initialComment,
                    'user_id' => $issueData['user_id'],
                    'issue_id' => $issue->id,
                ]);
            }

            // Assign labels if provided
            if (!empty($labels)) {
                foreach ($labels as $labelTitle) {
                    Label::create([
                        'title' => $labelTitle,
                        'issue_id' => $issue->id,
                    ]);
                }
            }

            return $issue->load(['comments', 'labels']);
        });
    }

    /**
     * Generate unique issue code
     */
    protected function generateUniqueCode(): string
    {
        do {
            $code = 'ISS-' . strtoupper(Str::random(6));
        } while (Issue::where('code', $code)->exists());

        return $code;
    }

    /**
     * Get all issues with comments count
     */
    public function getAllWithCommentsCount(): Collection
    {
        return Issue::withCount('comments')->get();
    }

    /**
     * Get open issues for a specific project
     */
    public function getOpenIssuesByProject(int $projectId): Collection
    {
        return Issue::open()
            ->whereRelation('project', 'id', $projectId)
            ->with(['user', 'project'])
            ->get();
    }

    /**
     * Get urgent open issues
     */
    public function getUrgentOpenIssues(): Collection
    {
        return Issue::open()->urgent()->with(['user', 'project'])->get();
    }

    /**
     * Get issues with comments and labels
     */
    public function getIssuesWithDetails(): Collection
    {
        return Issue::with(['comments.user', 'labels', 'user', 'project'])
            ->withCount('comments')
            ->get();
    }

    /**
     * Update issue status
     */
    public function updateStatus(Issue $issue, string $status): bool
    {
        return $issue->update(['status' => $status]);
    }

    /**
     * Assign issue to user
     */
    public function assignToUser(Issue $issue, int $userId): bool
    {
        return $issue->update(['user_id' => $userId]);
    }

    /**
     * Get completed issues count by user
     */
    public function getCompletedIssuesCountByUser(): Collection
    {
        return \App\Models\User::withCount(['issues' => function ($query) {
            $query->where('status', 'resolved');
        }])->get();
    }
}

