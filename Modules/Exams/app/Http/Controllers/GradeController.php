<?php

namespace Modules\Exams\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Modules\Exams\Events\GradeRecorded;
use Modules\Exams\Http\Requests\StoreGradeRequest;
use Modules\Exams\Http\Requests\UpdateGradeRequest;
use Modules\Exams\Models\Exam;
use Modules\Exams\Models\Grade;
use Modules\StudentAdmission\Services\StudentService;

class GradeController
{
    public function __construct(
        private StudentService $studentService
    ) {}

    public function index(): View
    {
        Gate::authorize('viewAny', Grade::class);

        $grades = Grade::query()
            ->with(['exam.course', 'exam.teacher', 'student.application'])
            ->latest()
            ->paginate(15);

        return view('exams::grades.index', compact('grades'));
    }

    public function show(Grade $grade): View
    {
        Gate::authorize('view', $grade);

        $grade->load(['exam.course', 'exam.teacher', 'student.application']);

        return view('exams::grades.show', compact('grade'));
    }

    public function create(): View
    {
        Gate::authorize('create', Grade::class);

        $exams = Exam::with(['course', 'teacher'])->get();
        $students = $this->studentService->getAllStudents();

        return view('exams::grades.create', compact('exams', 'students'));
    }

    public function store(StoreGradeRequest $request): RedirectResponse
    {
        Gate::authorize('create', Grade::class);

        $grade = Grade::create($request->validated());

        GradeRecorded::dispatch($grade);

        return redirect()
            ->route('exams.grades.show', $grade)
            ->with('success', 'Grade created successfully.');
    }

    public function edit(Grade $grade): View
    {
        Gate::authorize('update', $grade);

        $exams = Exam::with(['course', 'teacher'])->get();
        $students = $this->studentService->getAllStudents();

        return view('exams::grades.edit', compact('grade', 'exams', 'students'));
    }

    public function update(UpdateGradeRequest $request, Grade $grade): RedirectResponse
    {
        Gate::authorize('update', $grade);

        $grade->update($request->validated());

        return redirect()
            ->route('exams.grades.show', $grade)
            ->with('success', 'Grade updated successfully.');
    }

    public function destroy(Grade $grade): RedirectResponse
    {
        Gate::authorize('delete', $grade);

        $grade->delete();

        return redirect()
            ->route('exams.grades.index')
            ->with('success', 'Grade deleted successfully.');
    }
}
