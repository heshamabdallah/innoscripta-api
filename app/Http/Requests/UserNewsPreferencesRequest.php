<?php

namespace App\Http\Requests;

use App\Models\NewsAuthor;
use App\Models\NewsCategory;
use App\Models\NewsSource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserNewsPreferencesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'author_ids' => [
                'sometimes',
                'array',
            ],
            'author_ids.*' => [
                'integer',
                'distinct',
                Rule::exists(NewsAuthor::class, 'id'),
            ],
            'category_ids' => [
                'sometimes',
                'array',
            ],
            'category_ids.*' => [
                'integer',
                'distinct',
                Rule::exists(NewsCategory::class, 'id'),
            ],
            'source_ids' => [
                'sometimes',
                'array',
            ],
            'source_ids.*' => [
                'integer',
                'distinct',
                Rule::exists(NewsSource::class, 'id'),
            ],
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (
                ! $this->has('author_ids') &&
                ! $this->has('category_ids') &&
                ! $this->has('source_ids')
            ) {
                $validator->errors()
                    ->add('preferences', 'At least one of author_ids, category_ids, or source_ids must be present.');
            }
        });
    }
}
