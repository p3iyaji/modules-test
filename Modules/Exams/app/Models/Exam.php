<?php

namespace Modules\Exams\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Modules\StudentAdmission\Models\Course;

class Exam extends Model
{
    protected $fillable = [
        'teacher_id',
        'course_id',
        'exam_date_time',
    ];

    protected function casts(): array
    {
        return [
            'exam_date_time' => 'datetime',
        ];
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
