<?php

namespace App\Http\Requests;

class StoreLabelRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'issue_id' => 'required|exists:issues,id',
        ];
    }
}

