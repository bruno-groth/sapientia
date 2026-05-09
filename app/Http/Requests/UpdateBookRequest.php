<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('book'));
    }

    public function rules(): array
    {
        return [
            'title'     => ['required', 'string', 'max:255'],
            'author'    => ['nullable', 'string', 'max:150'],
            'cover_url' => ['nullable', 'url', 'max:500'],
            'year'      => ['nullable', 'integer', 'min:-3000', 'max:' . date('Y')],
            'notes'     => ['nullable', 'string', 'max:5000'],
        ];
    }
}
