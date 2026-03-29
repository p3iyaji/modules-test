<?php

namespace Modules\StudentAdmission\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Modules\StudentAdmission\Http\Requests\StoreStudentRequest;
use Modules\StudentAdmission\Http\Requests\UpdateStudentRequest;
use Modules\StudentAdmission\Models\Student;
use Modules\StudentAdmission\Models\Application;
use Modules\StudentAdmission\Models\Course;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', Student::class);

        $students = Student::query()->with('application')->latest()->paginate(15);

        return view('studentadmission::students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Student::class);

        $applications = Application::all();

        return view('studentadmission::students.create', compact('applications'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        Gate::authorize('create', Student::class);

        $student = Student::create($request->validated());

        return redirect()->route('studentadmission.students.show', compact('student'))->with('success', 'Student created successfully.');
    }

    /**
     * Show the specified resource.
     */
    public function show(Student $student)
    {
        Gate::authorize('view', $student);

        return view('studentadmission::students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        Gate::authorize('update', $student);

        $availableCourses = Course::all();

        $applications = Application::all();

        return view('studentadmission::students.edit', compact('student', 'applications', 'availableCourses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        Gate::authorize('update', $student);

        $student->update($request->validated());

        if ($request->has('courses')) {
            $student->courses()->sync($request->input('courses'));
        }

        return redirect()->route('studentadmission.students.show', compact('student'))->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        Gate::authorize('delete', $student);

        $student->delete();

        return redirect()->route('studentadmission.students.index')->with('success', 'Student deleted successfully.');
    }
}
