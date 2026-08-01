<?php

namespace App\Http\Requests;

use App\Enums\ContentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $type = $this->input('type');

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::enum(ContentType::class)],
            'position' => ['required', 'integer', 'min:1'],
            'body' => ['nullable', 'string'],
        ];

        if ($type === ContentType::LINK->value || $type === ContentType::VIDEO->value) {
            $rules['url'] = ['required', 'url', 'max:2048'];
        }

        if ($type === ContentType::FILE->value) {
            $rules['file'] = ['nullable', 'file', 'mimes:pdf,docx,pptx,jpg,jpeg,png,webp', 'max:25600'];
        }

        return $rules;
    }
}
