<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use App\Http\Resources\IssueResource;
use App\Models\Issue;
use App\Services\IssueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    public function __construct(
        protected IssueService $issueService
    ) {}

    /**
     * Display a listing of issues with comments count
     */
    public function index(): JsonResponse
    {
        $issues = $this->issueService->getIssuesWithDetails();
        return success($issues, 'Issues retrieved successfully', IssueResource::class);
    }

    /**
     * Store a newly created issue with transaction
     */
    public function store(StoreIssueRequest $request): JsonResponse
    {
        $data = $request->validated();
        $initialComment = $data['initial_comment'] ?? null;
        $labels = $data['labels'] ?? [];

        unset($data['initial_comment'], $data['labels']);

        $issue = $this->issueService->createIssueWithDetails($data, $initialComment, $labels);
        
        return createdSuccess($issue, 'Issue created successfully', IssueResource::class);
    }

    /**
     * Display the specified issue
     */
    public function show(Issue $issue): JsonResponse
    {
        $issue->load(['comments.user', 'labels', 'user', 'project']);
        return success($issue, 'Issue retrieved successfully', IssueResource::class);
    }

    /**
     * Update the specified issue
     */
    public function update(UpdateIssueRequest $request, Issue $issue): JsonResponse
    {
        $this->issueService->update($issue, $request->validated());
        return success($issue->fresh(['comments', 'labels', 'user', 'project']), 'Issue updated successfully', IssueResource::class);
    }

    /**
     * Remove the specified issue
     */
    public function destroy(Issue $issue): JsonResponse
    {
        $this->issueService->delete($issue);
        return success(null, 'Issue deleted successfully');
    }

    /**
     * Get open issues for a specific project
     */
    public function openIssuesByProject(Request $request): JsonResponse
    {
        $request->validate(['project_id' => 'required|exists:projects,id']);
        $issues = $this->issueService->getOpenIssuesByProject($request->project_id);
        return success($issues, 'Open issues retrieved successfully', IssueResource::class);
    }

    /**
     * Get urgent open issues
     */
    public function urgentOpenIssues(): JsonResponse
    {
        $issues = $this->issueService->getUrgentOpenIssues();
        return success($issues, 'Urgent open issues retrieved successfully', IssueResource::class);
    }

    /**
     * Get completed issues count by user
     */
    public function completedIssuesByUser(): JsonResponse
    {
        $users = $this->issueService->getCompletedIssuesCountByUser();
        return success($users, 'Completed issues count retrieved successfully');
    }
}

