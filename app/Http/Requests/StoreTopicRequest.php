<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTopicRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Topic::class);
    }

    public function rules(): array
    {
        return [
            'subdomain_id' => ['required', 'integer', 'exists:subdomains,id'],
            'name'         => ['required', 'string', 'max:150'],
            'description'  => ['nullable', 'string'],
            'order'        => ['nullable', 'integer', 'min:0'],
            'is_skipped'   => ['nullable', 'boolean'],
        ];
    }
}
