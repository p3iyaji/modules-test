<?php

namespace Modules\StudentAdmission\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'application_id' => ['required', 'exists:applications,id'],
            'expires_at' => ['nullable', 'date', 'after:accepted_at'],
            'accepted_at' => ['nullable', 'date'],
            'rejected_at' => ['nullable', 'date', 'after_or_equal:now'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
