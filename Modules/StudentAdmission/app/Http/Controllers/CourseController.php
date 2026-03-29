<?php

namespace Modules\StudentAdmission\Http\Controllers;

use Modules\StudentAdmission\Models\Course;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Modules\StudentAdmission\Http\Requests\StoreCourseRequest;
use Modules\StudentAdmission\Http\Requests\UpdateCourseRequest;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', Course::class);

        $courses = Course::paginate(15);
        return view('studentadmission::courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Course::class);

        return view('studentadmission::courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request)
    {
        Gate::authorize('create', Course::class);

        $course = Course::create($request->validated());
        return redirect()->route('studentadmission.courses.show', compact('course'))->with('success', 'Course created successfully.');
    }

    /**
     * Show the specified resource.
     */
    public function show(Course $course)
    {
        Gate::authorize('view', $course);

        return view('studentadmission::courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        Gate::authorize('update', $course);

        return view('studentadmission::courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        return redirect()->route('studentadmission.courses.show', compact('course'))->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        Gate::authorize('delete', $course);

        $course->delete();

        return redirect()->route('studentadmission.courses.index')->with('success', 'Course deleted successfully.');
    }
}
