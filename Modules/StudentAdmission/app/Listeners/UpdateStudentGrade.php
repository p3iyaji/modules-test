<?php

namespace Modules\StudentAdmission\Listeners;

use App\Mail\ExamGradeRecorded;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Exams\Events\GradeRecorded;
use Illuminate\Support\Facades\Mail;

class UpdateStudentGrade
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(GradeRecorded $event): void
    {
        $student = $event->grade->student()->first()->application()->first()->name;
        $email = $event->grade->student()->first()->application()->first()->email;
        $course = $event->grade->exam()->first()->course()->first()->name;
        $grade = $event->grade->grade;

        info("Updating grade for student: {$student} with email: {$email}, new grade: {$grade}, for course: {$course}");
        Mail::to($email)->queue(new ExamGradeRecorded($student, $grade, $course, $email));
    }
}
