<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(
        protected CommentService $commentService
    ) {}

    /**
     * Display a listing of comments
     */
    public function index(): JsonResponse
    {
        $comments = Comment::with(['user', 'issue'])->get();
        return success($comments, 'Comments retrieved successfully', CommentResource::class);
    }

    /**
     * Store a newly created comment
     */
    public function store(StoreCommentRequest $request): JsonResponse
    {
        $comment = $this->commentService->create($request->validated());
        return createdSuccess($comment->load('user'), 'Comment created successfully', CommentResource::class);
    }

    /**
     * Display the specified comment
     */
    public function show(Comment $comment): JsonResponse
    {
        $comment->load(['user', 'issue']);
        return success($comment, 'Comment retrieved successfully', CommentResource::class);
    }

    /**
     * Update the specified comment
     */
    public function update(UpdateCommentRequest $request, Comment $comment): JsonResponse
    {
        $this->commentService->update($comment, $request->validated());
        return success($comment->fresh('user'), 'Comment updated successfully', CommentResource::class);
    }

    /**
     * Remove the specified comment
     */
    public function destroy(Comment $comment): JsonResponse
    {
        $this->commentService->delete($comment);
        return success(null, 'Comment deleted successfully');
    }

    /**
     * Get comments by issue
     */
    public function commentsByIssue(Request $request): JsonResponse
    {
        $request->validate(['issue_id' => 'required|exists:issues,id']);
        $comments = $this->commentService->getCommentsByIssue($request->issue_id);
        return success($comments, 'Comments retrieved successfully', CommentResource::class);
    }

    /**
     * Get comments by user
     */
    public function commentsByUser(Request $request): JsonResponse
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        $comments = $this->commentService->getCommentsByUser($request->user_id);
        return success($comments, 'Comments retrieved successfully', CommentResource::class);
    }
}

