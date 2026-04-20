<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubjectRequest;
use App\Models\Subject;

/**
 * SubjectController manages academic subject operations
 * Staff and admin can create, update, and delete subjects
 * All authenticated users can view subject listings
 */
class SubjectController extends Controller
{
    /**
     * Display all subjects
     * Available to all authenticated users
     * 
     * @return \Illuminate\View\View Subjects list view
     */
    public function index()
    {
        $subjects = Subject::all();
        return view('subjects.index', ['subjects' => $subjects]);
    }

    /**
     * Show the create subject form
     * Staff and admin only
     * 
     * @return \Illuminate\View\View Subject creation form view
     */
    public function create()
    {
        return view('subjects.create');
    }

    /**
     * Store new subject in database
     * Staff and admin only - creates new academic subject
     * 
     * @param SubjectRequest $request Validated subject data
     * @return \Illuminate\Http\RedirectResponse Redirect to subjects list with success message
     */
    public function store(SubjectRequest $request)
    {
        Subject::create($request->validated());
        return redirect()->route('subjects.index')->with('success', 'Subject created successfully.');
    }

    /**
     * Show the edit subject form
     * Staff and admin only - displays form with subject data
     * 
     * @param Subject $subject The subject to edit
     * @return \Illuminate\View\View Subject edit form view
     */
    public function edit(Subject $subject)
    {
        return view('subjects.edit', ['subject' => $subject]);
    }

    /**
     * Update subject information in database
     * Staff and admin only - updates subject details
     * 
     * @param SubjectRequest $request Validated subject data
     * @param Subject $subject The subject to update
     * @return \Illuminate\Http\RedirectResponse Redirect to subjects list with success message
     */
    public function update(SubjectRequest $request, Subject $subject)
    {
        $subject->update($request->validated());
        return redirect()->route('subjects.index')->with('success', 'Subject updated successfully.');
    }

    /**
     * Delete subject from database
     * Staff and admin only - removes academic subject
     * 
     * @param Subject $subject The subject to delete
     * @return \Illuminate\Http\RedirectResponse Redirect to subjects list with success message
     */
    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully.');
    }
}
