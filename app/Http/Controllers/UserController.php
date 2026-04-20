<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * UserController manages user account operations
 * Admin-only access for CRUD operations on user accounts
 */
class UserController extends Controller
{
    /**
     * Display list of all users
     * Admin only - retrieves all users from database
     * 
     * @return \Illuminate\View\View Users list view
     */
    public function index()
    {
        $users = User::all();
        return view('users.index', ['users' => $users]);
    }

    /**
     * Show the create new user form
     * Admin only - displays form for creating new user account
     * 
     * @return \Illuminate\View\View User creation form view
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store new user in database
     * Admin only - creates new user account with encrypted password
     * 
     * @param StoreUserRequest $request Validated user creation data
     * @return \Illuminate\Http\RedirectResponse Redirect to users list with success message
     */
    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'username' => $request->input('username'),
            'password' => Hash::make($request->input('password')),
            'account_type' => $request->input('account_type'),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Show the edit user form
     * Admin only - displays form populated with user data
     * 
     * @param User $user The user to edit
     * @return \Illuminate\View\View User edit form view
     */
    public function edit(User $user)
    {
        return view('users.edit', ['user' => $user]);
    }

    /**
     * Update user information in database
     * Admin only - updates username and account type
     * 
     * @param UpdateUserRequest $request Validated user update data
     * @param User $user The user to update
     * @return \Illuminate\Http\RedirectResponse Redirect to users list with success message
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update([
            'username' => $request->input('username'),
            'account_type' => $request->input('account_type'),
            'updated_by' => auth()->id(),
            'updated_on' => now(),
        ]);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Delete user from database
     * Admin only - prevents deletion of admin accounts
     * 
     * @param User $user The user to delete
     * @return \Illuminate\Http\RedirectResponse Redirect to users list with success/error message
     */
    public function destroy(User $user)
    {
        // Prevent deleting any admin
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot delete admin users.');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
