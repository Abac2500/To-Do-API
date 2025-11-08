<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|min:1',
            'description' => 'sometimes|nullable|string',
            'status' => 'sometimes|string|in:pending,in_progress,done',
        ];
    }
}
