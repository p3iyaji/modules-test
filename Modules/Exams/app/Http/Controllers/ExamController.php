<?php

namespace Modules\Exams\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use App\Enums\Role;
use App\Models\User;
use Modules\Exams\Events\GradeRecorded;
use Modules\Exams\Http\Requests\StoreExamRequest;
use Modules\Exams\Http\Requests\UpdateExamRequest;
use Modules\Exams\Models\Exam;
use Modules\Exams\Models\Grade;
use Modules\StudentAdmission\Services\CourseService;

class ExamController
{
    public function __construct(
        private CourseService $courseService
    ) {}

    public function index(): View
    {
        Gate::authorize('viewAny', Exam::class);

        $exams = Exam::query()
            ->with(['teacher', 'course'])
            ->latest('exam_date_time')
            ->paginate(15);

        return view('exams::exams.index', compact('exams'));
    }

    public function show(Exam $exam): View
    {
        Gate::authorize('view', $exam);

        $exam->load(['teacher', 'course', 'grades.student.application']);

        return view('exams::exams.show', compact('exam'));
    }

    public function create(): View
    {
        Gate::authorize('create', Exam::class);

        $teachers = User::where('role', Role::TEACHER)->get();
        $courses = $this->courseService->getAllCourses();

        return view('exams::exams.create', compact('teachers', 'courses'));
    }

    public function store(StoreExamRequest $request): RedirectResponse
    {
        Gate::authorize('create', Exam::class);

        $exam = Exam::create($request->validated());

        return redirect()
            ->route('exams.exams.show', $exam)
            ->with('success', 'Exam created successfully.');
    }

    public function edit(Exam $exam): View
    {
        Gate::authorize('update', $exam);

        $teachers = User::where('role', Role::TEACHER)->get();
        $courses = $this->courseService->getAllCourses();

        return view('exams::exams.edit', compact('exam', 'teachers', 'courses'));
    }

    public function update(UpdateExamRequest $request, Exam $exam): RedirectResponse
    {
        Gate::authorize('update', $exam);

        $exam->update($request->validated());

        return redirect()
            ->route('exams.exams.show', $exam)
            ->with('success', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        Gate::authorize('delete', $exam);

        $exam->delete();

        return redirect()
            ->route('exams.exams.index')
            ->with('success', 'Exam deleted successfully.');
    }
}
