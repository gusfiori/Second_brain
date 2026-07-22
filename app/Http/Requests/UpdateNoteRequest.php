<?php

namespace App\Http\Requests;

use App\Models\Topic;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('note'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:50000'],

            'topic_ids' => ['nullable', 'array'],

            'topic_ids.*' => [
                'integer',
                'distinct',
                Rule::exists(Topic::class, 'id')
                    ->where(
                        fn (Builder $query): Builder => $query->where(
                            'user_id',
                            $this->user()->id
                        )
                    ),
            ],
        ];
    }
}
