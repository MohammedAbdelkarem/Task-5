<?php

namespace App\Services;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class CommentService
 */
class CommentService extends MainService
{
    protected function model(): string
    {
        return Comment::class;
    }

    /**
     * Get all comments for a specific issue
     */
    public function getCommentsByIssue(int $issueId): Collection
    {
        return Comment::where('issue_id', $issueId)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get all comments by a specific user
     */
    public function getCommentsByUser(int $userId): Collection
    {
        return Comment::where('user_id', $userId)
            ->with('issue')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}

