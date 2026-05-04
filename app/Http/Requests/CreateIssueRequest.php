<?php

namespace App\Http\Requests;

use App\Http\Responses\ApiJson;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class CreateIssueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('status')) {
            $this->merge(['status' => 'open']);
        }
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10', 'max:10000'],
            'priority' => ['required', 'string', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'category' => ['required', 'string', 'max:100'],
            'status' => ['string', Rule::in(['open', 'in_progress', 'resolved', 'closed'])],
            'due_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'A title is required.',
            'title.max' => 'The title may not be longer than 255 characters.',
            'description.required' => 'A description is required.',
            'description.min' => 'The description must be at least 10 characters.',
            'description.max' => 'The description may not be longer than 10000 characters.',
            'priority.required' => 'A priority is required.',
            'priority.in' => 'Priority must be one of: low, medium, high, urgent.',
            'category.required' => 'A category is required.',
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
