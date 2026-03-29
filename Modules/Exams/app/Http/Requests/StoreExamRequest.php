<?php

namespace Modules\Exams\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExamRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'teacher_id' => ['required', 'exists:users,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'exam_date_time' => ['required', 'date', 'after:now'],
        ];
    }

    public function messages(): array
    {
        return [
            'teacher_id.required' => 'The teacher field is required.',
            'teacher_id.exists' => 'The selected teacher is invalid.',
            'course_id.required' => 'The course field is required.',
            'course_id.exists' => 'The selected course is invalid.',
            'exam_date_time.required' => 'The exam date and time field is required.',
            'exam_date_time.date' => 'The exam date and time must be a valid date.',
            'exam_date_time.after' => 'The exam date and time must be in the future.',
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
