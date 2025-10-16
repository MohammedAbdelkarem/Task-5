<?php

namespace App\Http\Requests;

use App\Enums\StatusEnum;
use App\Enums\PriorityEnum;
use Illuminate\Validation\Rule;

class StoreIssueRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['nullable', Rule::in(StatusEnum::values())],
            'priority' => ['nullable', Rule::in(PriorityEnum::values())],
            'code' => 'nullable|string|unique:issues,code',
            'due_window' => 'nullable|array',
            'due_window.start_date' => 'nullable|date',
            'due_window.end_date' => 'nullable|date|after_or_equal:due_window.start_date',
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'required|exists:users,id',
            'initial_comment' => 'nullable|string',
            'labels' => 'nullable|array',
            'labels.*' => 'string|max:255',
        ];
    }
}

