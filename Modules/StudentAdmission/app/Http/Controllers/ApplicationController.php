<?php

namespace Modules\StudentAdmission\Http\Controllers;

use Modules\StudentAdmission\Models\Application;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Gate;
use Modules\StudentAdmission\Http\Requests\StoreApplicationRequest;
use Modules\StudentAdmission\Http\Requests\UpdateApplicationRequest;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', Application::class);

        $applications = Application::query()->with('student')->latest()->paginate(15);

        return view('studentadmission::applications.index', compact('applications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Application::class);

        $statuses = [
            'pending' => 'Pending',
            'accepted' => 'Accepted',
            'rejected' => 'Rejected',
        ];
        return view('studentadmission::applications.create', compact('statuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreApplicationRequest $request)
    {
        Gate::authorize('create', Application::class);

        $validated = $request->validated();

        $application = Application::create($validated);

        return redirect()->route('studentadmission.applications.index', compact('application'))->with('success', 'Application created successfully.');
    }

    /**
     * Show the specified resource.
     */
    public function show(Application $application)
    {
        Gate::authorize('view', $application);

        return view('studentadmission::applications.show', compact('application'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Application $application)
    {
        Gate::authorize('update', $application);

        $statuses = [
            'pending' => 'Pending',
            'accepted' => 'Accepted',
            'rejected' => 'Rejected',
        ];

        return view('studentadmission::applications.edit', compact('application', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateApplicationRequest $request, Application $application)
    {
        Gate::authorize('update', $application);

        $validated = $request->validated();

        $application->update($validated);

        return redirect()->route('studentadmission.applications.index', compact('application'))->with('success', 'Application updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application)
    {
        Gate::authorize('delete', $application);

        $application->delete();

        return redirect()->route('studentadmission.applications.index')->with('success', 'Application deleted successfully.');
    }
}
