<?php

namespace Modules\StudentAdmission\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\StudentAdmission\Database\Factories\CourseFactory;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class)->withTimestamps();
    }
}
