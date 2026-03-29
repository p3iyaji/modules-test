<?php

namespace Modules\StudentAdmission\Services;

use Modules\StudentAdmission\Models\Course;

class CourseService
{
    public function getAllCourses()
    {
        return Course::all();
    }
}
