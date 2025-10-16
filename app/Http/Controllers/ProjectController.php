<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    public function __construct(
        protected ProjectService $projectService
    ) {}

    /**
     * Display a listing of projects
     */
    public function index(): JsonResponse
    {
        $projects = $this->projectService->getAllWithIssuesCount();
        return success($projects, 'Projects retrieved successfully', ProjectResource::class);
    }

    /**
     * Store a newly created project
     */
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = $this->projectService->create($request->validated());
        return createdSuccess($project, 'Project created successfully', ProjectResource::class);
    }

    /**
     * Display the specified project
     */
    public function show(Project $project): JsonResponse
    {
        $project->load(['issues']);
        return success($project, 'Project retrieved successfully', ProjectResource::class);
    }

    /**
     * Update the specified project
     */
    public function update(UpdateProjectRequest $request, Project $project): JsonResponse
    {
        $this->projectService->update($project, $request->validated());
        return success($project->fresh(), 'Project updated successfully', ProjectResource::class);
    }

    /**
     * Remove the specified project
     */
    public function destroy(Project $project): JsonResponse
    {
        $this->projectService->delete($project);
        return success(null, 'Project deleted successfully');
    }
}

