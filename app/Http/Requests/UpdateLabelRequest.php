<?php

namespace App\Http\Requests;

class UpdateLabelRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'issue_id' => 'sometimes|required|exists:issues,id',
        ];
    }
}

