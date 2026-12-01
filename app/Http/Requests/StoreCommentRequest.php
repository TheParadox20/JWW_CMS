<?php

namespace App\Http\Requests;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $commentable = $this->commentable();

        return [
            'author_name' => ['required', 'string', 'max:80'],
            'body' => ['required', 'string', 'max:2000'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('comments', 'id')
                    ->where('commentable_type', $commentable->getMorphClass())
                    ->where('commentable_id', $commentable->getKey())
                    ->where('is_approved', true),
            ],
            'form' => ['required', 'string', 'max:120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'author_name' => 'name',
            'body' => 'comment',
            'parent_id' => 'comment you are replying to',
        ];
    }

    /**
     * The article or video being commented on, resolved from the route.
     */
    public function commentable(): Model
    {
        return $this->route('article') ?? $this->route('video');
    }

    /**
     * Send the visitor back to the form they submitted, rather than the top of the page.
     */
    protected function getRedirectUrl(): string
    {
        return strtok(url()->previous(), '#').'#'.$this->input('form');
    }
}
