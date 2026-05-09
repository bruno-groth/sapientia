<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConceptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('concept'));
    }

    public function rules(): array
    {
        return [
            'name'        => ['sometimes', 'required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'difficulty'  => ['nullable', 'integer', 'min:1', 'max:5'],
            'weight'      => ['nullable', 'numeric', 'min:0.01', 'max:9.99'],
            'order'       => ['nullable', 'integer', 'min:0'],
            'is_skipped'  => ['nullable', 'boolean'],
        ];
    }
}
