<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use Illuminate\Support\Facades\Hash;

/**
 * PasswordController manages user password changes
 * Validates current password and updates with new password
 */
class PasswordController extends Controller
{
    /**
     * Display the change password form
     * Available to all authenticated users
     * 
     * @return \Illuminate\View\View The change password form view
     */
    public function showChangeForm()
    {
        return view('users.change-password');
    }

    /**
     * Update user password with validation
     * Verifies current password before allowing change
     * 
     * @param ChangePasswordRequest $request Validated password form data
     * @return \Illuminate\Http\RedirectResponse Redirect to home with success/error message
     */
    public function update(ChangePasswordRequest $request)
    {
        $user = auth()->user();

        // Verify current password
        if (!Hash::check($request->input('current_password'), $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->input('new_password')),
            'updated_by' => $user->id,
            'updated_on' => now(),
        ]);

        return redirect()->route('home')->with('success', 'Password changed successfully.');
    }
}
