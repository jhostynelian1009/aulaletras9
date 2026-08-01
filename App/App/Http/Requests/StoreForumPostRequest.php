<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreForumPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('forum_id') && $this->route('forum')) {
            $forum = $this->route('forum');
            $this->merge([
                'forum_id' => is_object($forum) ? $forum->id : $forum,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'forum_id' => ['required', 'exists:forums,id'],
            'parent_id' => ['nullable', 'exists:forum_posts,id'],
            'body' => ['required', 'string'],
        ];
    }
}
