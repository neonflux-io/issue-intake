<?php

namespace App\Http\Requests;

use App\Http\Responses\ApiJson;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateIssueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string', 'min:10', 'max:10000'],
            'priority' => ['sometimes', 'string', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'category' => ['sometimes', 'string', 'max:100'],
            'status' => ['sometimes', 'string', Rule::in(['open', 'in_progress', 'resolved', 'closed'])],
            'due_at' => ['sometimes', 'nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.max' => 'The title may not be longer than 255 characters.',
            'description.min' => 'The description must be at least 10 characters.',
            'description.max' => 'The description may not be longer than 10000 characters.',
            'priority.in' => 'Priority must be one of: low, medium, high, urgent.',
            'category.max' => 'The category may not be longer than 100 characters.',
            'status.in' => 'Status must be one of: open, in_progress, resolved, closed.',
            'due_at.date' => 'Due date must be a valid date.',
        ];
    }

    public function attributes(): array
    {
        return ['due_at' => 'due date'];
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($this->expectsJson() || $this->is('api/*')) {
            throw new HttpResponseException(ApiJson::validationFailed($validator));
        }

        parent::failedValidation($validator);
    }
}
