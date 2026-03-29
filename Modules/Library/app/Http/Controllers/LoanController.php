<?php

namespace Modules\Library\Http\Controllers;

use App\Models\User;
use Modules\Library\Models\Loan;
use Modules\Library\Models\Book;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Modules\Library\Http\Requests\StoreLoanRequest;
use Modules\Library\Http\Requests\UpdateLoanRequest;
use Modules\StudentAdmission\Services\StudentService;
use Symfony\Component\HttpKernel\HttpCache\Store;
use Termwind\Components\Li;

class LoanController extends Controller
{
    public $studentService;
    public function __construct(StudentService $studentService)
    {
        $this->studentService = $studentService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        Gate::authorize('viewAny', Loan::class);

        $loans = Loan::query()->with('book', 'student')->latest()->paginate(15);
        return view('library::loans.index', compact('loans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Loan::class);

        $books = Book::all();
        $users = User::all();
        $students = $this->studentService->getAllStudents();

        return view('library::loans.create', compact('books', 'users', 'students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLoanRequest $request)
    {
        Gate::authorize('create', Loan::class);

        $validated = $request->validated();

        $loan = Loan::create($validated);

        return redirect()->route('library.loans.show', compact('loan'))->with('success', 'Loan created successfully.');
    }

    /**
     * Show the specified resource.
     */
    public function show(Loan $loan)
    {
        Gate::authorize('view', $loan);

        return view('library::loans.show', compact('loan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Loan $loan)
    {
        Gate::authorize('update', $loan);

        $users = User::all();
        $books = Book::all();
        $students = $this->studentService->getAllStudents();

        return view('library::loans.edit', compact('loan', 'users', 'books', 'students'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLoanRequest $request, Loan $loan)
    {
        Gate::authorize('update', $loan);

        $validated = $request->validated();

        $loan->update($validated);

        return redirect()->route('library.loans.show', compact('loan'))->with('success', 'Loan updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Loan $loan)
    {
        Gate::authorize('delete', $loan);

        $loan->delete();

        return redirect()->route('library.loans.index')->with('success', 'Loan deleted successfully.');
    }
}
