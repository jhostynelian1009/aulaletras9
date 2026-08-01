<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'answers' => ['nullable', 'array'],
            'answers.*.option_id' => ['nullable', 'integer'],
            'answers.*.selected_options' => ['nullable', 'array'],
            'answers.*.answer_text' => ['nullable', 'string'],
        ];
    }
}
