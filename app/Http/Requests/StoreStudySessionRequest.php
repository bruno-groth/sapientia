<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudySessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\StudySession::class);
    }

    public function rules(): array
    {
        return [
            'concept_id'       => ['required', 'integer', Rule::exists('concepts', 'id')->where('tenant_id', $this->user()->tenant_id)],
            'book_id'          => ['nullable', 'integer', Rule::exists('books', 'id')->where('tenant_id', $this->user()->tenant_id)],
            'date'             => ['required', 'date', 'before_or_equal:today'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:480'],
            'notes'            => ['nullable', 'string', 'max:5000'],
        ];
    }
}
