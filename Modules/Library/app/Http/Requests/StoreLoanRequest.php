<?php

namespace Modules\Library\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'book_id' => 'required|exists:books,id',
            'student_id' => 'required|exists:students,id',
            'loaned_at' => 'required|date|after_or_equal:2020-01-01 00:00:00',
            'due_at' => 'required|date|after:loaned_at',
            'returned_at' => 'nullable|date|after_or_equal:loaned_at',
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
