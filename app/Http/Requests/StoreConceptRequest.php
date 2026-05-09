<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConceptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Concept::class);
    }

    public function rules(): array
    {
        return [
            'topic_id'    => ['required', 'integer', 'exists:topics,id'],
            'name'        => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'difficulty'  => ['nullable', 'integer', 'min:1', 'max:5'],
            'weight'      => ['nullable', 'numeric', 'min:0.01', 'max:9.99'],
            'order'       => ['nullable', 'integer', 'min:0'],
            'is_skipped'  => ['nullable', 'boolean'],
        ];
    }
}
