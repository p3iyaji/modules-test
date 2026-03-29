<?php

namespace Modules\StudentAdmission\Services;

use Modules\StudentAdmission\Models\Student;

class StudentService
{
    public function handle() {}

    public function getAllStudents()
    {
        return Student::all();
    }
}
