<?php

namespace App\Http\Requests;

class StoreCommentRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'content' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'issue_id' => 'required|exists:issues,id',
        ];
    }
}

