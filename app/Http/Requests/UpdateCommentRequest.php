<?php

namespace App\Http\Requests;

class UpdateCommentRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'content' => 'sometimes|required|string',
        ];
    }
}

