<?php

namespace App\Http\Requests;

use App\Enums\ActivityStatus;
use App\Enums\ActivityType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', Rule::enum(ActivityType::class)],
            'max_score' => ['required', 'numeric', 'gt:0'],
            'opens_at' => ['nullable', 'date'],
            'due_at' => ['nullable', 'date', 'after_or_equal:opens_at'],
            'attempts_allowed' => ['required', 'integer', 'min:1'],
            'allow_late_submissions' => ['boolean'],
            'status' => ['required', Rule::enum(ActivityStatus::class)],
        ];
    }
}
