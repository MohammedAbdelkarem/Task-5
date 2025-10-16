<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLabelRequest;
use App\Http\Requests\UpdateLabelRequest;
use App\Http\Resources\LabelResource;
use App\Models\Label;
use App\Services\LabelService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LabelController extends Controller
{
    public function __construct(
        protected LabelService $labelService
    ) {}

    /**
     * Display a listing of labels
     */
    public function index(): JsonResponse
    {
        $labels = Label::all();
        return success($labels, 'Labels retrieved successfully', LabelResource::class);
    }

    /**
     * Store a newly created label
     */
    public function store(StoreLabelRequest $request): JsonResponse
    {
        $label = $this->labelService->create($request->validated());
        return createdSuccess($label, 'Label created successfully', LabelResource::class);
    }

    /**
     * Display the specified label
     */
    public function show(Label $label): JsonResponse
    {
        return success($label, 'Label retrieved successfully', LabelResource::class);
    }

    /**
     * Update the specified label
     */
    public function update(UpdateLabelRequest $request, Label $label): JsonResponse
    {
        $this->labelService->update($label, $request->validated());
        return success($label->fresh(), 'Label updated successfully', LabelResource::class);
    }

    /**
     * Remove the specified label
     */
    public function destroy(Label $label): JsonResponse
    {
        $this->labelService->delete($label);
        return success(null, 'Label deleted successfully');
    }

    /**
     * Get labels by issue
     */
    public function labelsByIssue(Request $request): JsonResponse
    {
        $request->validate(['issue_id' => 'required|exists:issues,id']);
        $labels = $this->labelService->getLabelsByIssue($request->issue_id);
        return success($labels, 'Labels retrieved successfully', LabelResource::class);
    }
}

