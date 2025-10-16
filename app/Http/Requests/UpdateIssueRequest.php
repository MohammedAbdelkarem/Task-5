<?php

namespace App\Http\Requests;

use App\Enums\StatusEnum;
use App\Enums\PriorityEnum;
use Illuminate\Validation\Rule;

class UpdateIssueRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $issueId = $this->route('issue');

        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['sometimes', 'required', Rule::in(StatusEnum::values())],
            'priority' => ['sometimes', 'required', Rule::in(PriorityEnum::values())],
            'code' => 'sometimes|required|string|unique:issues,code,' . $issueId,
            'due_window' => 'nullable|array',
            'due_window.start_date' => 'nullable|date',
            'due_window.end_date' => 'nullable|date|after_or_equal:due_window.start_date',
            'project_id' => 'sometimes|required|exists:projects,id',
            'user_id' => 'sometimes|required|exists:users,id',
        ];
    }
}

