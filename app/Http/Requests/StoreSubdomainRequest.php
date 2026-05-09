<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubdomainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Subdomain::class);
    }

    public function rules(): array
    {
        return [
            'domain_id'   => ['required', 'integer', 'exists:domains,id'],
            'name'        => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'order'       => ['nullable', 'integer', 'min:0'],
        ];
    }
}
