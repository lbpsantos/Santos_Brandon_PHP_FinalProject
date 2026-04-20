<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProgramRequest;
use App\Models\Program;

/**
 * ProgramController manages academic program operations
 * Staff and admin can create, update, and delete programs
 * All authenticated users can view program listings
 */
class ProgramController extends Controller
{
    /**
     * Display all programs
     * Available to all authenticated users
     * 
     * @return \Illuminate\View\View Programs list view
     */
    public function index()
    {
        $programs = Program::all();
        return view('programs.index', ['programs' => $programs]);
    }

    /**
     * Show the create program form
     * Staff and admin only
     * 
     * @return \Illuminate\View\View Program creation form view
     */
    public function create()
    {
        return view('programs.create');
    }

    /**
     * Store new program in database
     * Staff and admin only - creates new academic program
     * 
     * @param ProgramRequest $request Validated program data
     * @return \Illuminate\Http\RedirectResponse Redirect to programs list with success message
     */
    public function store(ProgramRequest $request)
    {
        Program::create($request->validated());
        return redirect()->route('programs.index')->with('success', 'Program created successfully.');
    }

    /**
     * Show the edit program form
     * Staff and admin only - displays form with program data
     * 
     * @param Program $program The program to edit
     * @return \Illuminate\View\View Program edit form view
     */
    public function edit(Program $program)
    {
        return view('programs.edit', ['program' => $program]);
    }

    /**
     * Update program information in database
     * Staff and admin only - updates program details
     * 
     * @param ProgramRequest $request Validated program data
     * @param Program $program The program to update
     * @return \Illuminate\Http\RedirectResponse Redirect to programs list with success message
     */
    public function update(ProgramRequest $request, Program $program)
    {
        $program->update($request->validated());
        return redirect()->route('programs.index')->with('success', 'Program updated successfully.');
    }

    /**
     * Delete program from database
     * Staff and admin only - removes academic program
     * 
     * @param Program $program The program to delete
     * @return \Illuminate\Http\RedirectResponse Redirect to programs list with success message
     */
    public function destroy(Program $program)
    {
        $program->delete();
        return redirect()->route('programs.index')->with('success', 'Program deleted successfully.');
    }
}
