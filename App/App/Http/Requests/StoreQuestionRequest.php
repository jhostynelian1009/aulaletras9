<?php

namespace App\Http\Requests;

use App\Enums\QuestionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $type = $this->input('type');

        return [
            'activity_id' => ['required', 'exists:activities,id'],
            'prompt' => ['required', 'string'],
            'type' => ['required', Rule::enum(QuestionType::class)],
            'points' => ['required', 'numeric', 'gt:0'],
            'position' => ['required', 'integer', 'min:1'],
            'correct_text' => [$type === QuestionType::FILL_BLANK->value ? 'required' : 'nullable', 'string'],
            'options' => [$type !== QuestionType::FILL_BLANK->value ? 'required' : 'nullable', 'array'],
            'options.*.text' => ['required_with:options', 'string'],
            'options.*.is_correct' => ['nullable', 'boolean'],
        ];
    }
}
