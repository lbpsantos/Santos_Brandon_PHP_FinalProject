<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\PasswordController;

/**
 * Web Route Configuration
 * 
 * Routes are organized by access level:
 * 1. Public routes (root redirect)
 * 2. Guest routes (authentication forms) - 'guest' middleware
 * 3. Authenticated routes (protected) - 'auth' middleware
 *    - General authenticated routes (all users)
 *    - Academic management routes (staff/admin) - 'manage.academics' middleware
 *    - User management routes (admin only) - 'admin' middleware
 */

// Redirect root to home or login
Route::get('/', function () {
    return redirect()->route('home');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

/**
 * Logout Route
 * POST /logout - Available to authenticated users
 */
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/**
 * Protected Routes - Authenticated Users Only
 * Middleware: 'auth' - ensures user is logged in
 * 
 * Includes:
 * - Home/Dashboard page (all authenticated users)
 * - Password management (all authenticated users)
 * - Program/Subject viewing (all authenticated users)
 * - Program/Subject management (staff and admin via 'manage.academics')
 * - User management (admin only via 'admin')
 */
Route::middleware('auth')->group(function () {
    /**
     * Home Page
     * GET /home - Shows authenticated user dashboard
     */
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    /**
     * Password Management Routes
     * Available to all authenticated users
     * GET /change-password - Display password change form
     * POST /change-password - Process password change with validation
     */
    Route::get('/change-password', [PasswordController::class, 'showChangeForm'])->name('password.change');
    Route::post('/change-password', [PasswordController::class, 'update'])->name('password.update');

    /**
     * View-Only Program and Subject Routes
     * Available to all authenticated users
     * GET /programs - List all programs
     * GET /subjects - List all subjects
     */
    Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');

    /**
     * Program Management Routes - Staff and Admin Only
     * Middleware: 'manage.academics' - ensures user is staff or admin
     * GET /programs/create - Display program creation form
     * POST /programs - Store new program
     * GET /programs/{program}/edit - Display program edit form
     * PUT /programs/{program} - Update existing program
     * DELETE /programs/{program} - Delete program
     */
    Route::middleware('manage.academics')->group(function () {
        Route::get('/programs/create', [ProgramController::class, 'create'])->name('programs.create');
        Route::post('/programs', [ProgramController::class, 'store'])->name('programs.store');
        Route::get('/programs/{program}/edit', [ProgramController::class, 'edit'])->name('programs.edit');
        Route::put('/programs/{program}', [ProgramController::class, 'update'])->name('programs.update');
        Route::delete('/programs/{program}', [ProgramController::class, 'destroy'])->name('programs.destroy');
    });

    /**
     * Subject Management Routes - Staff and Admin Only
     * Middleware: 'manage.academics' - ensures user is staff or admin
     * GET /subjects/create - Display subject creation form
     * POST /subjects - Store new subject
     * GET /subjects/{subject}/edit - Display subject edit form
     * PUT /subjects/{subject} - Update existing subject
     * DELETE /subjects/{subject} - Delete subject
     */
    Route::middleware('manage.academics')->group(function () {
        Route::get('/subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
        Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
        Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');
        Route::put('/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
        Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');
    });

    /**
     * User Management Routes - Admin Only
     * Middleware: 'admin' - ensures user is admin
     * Uses Laravel resource routing for full CRUD:
     * GET /users - List all users
     * GET /users/create - Display user creation form
     * POST /users - Store new user
     * GET /users/{user}/edit - Display user edit form
     * PUT /users/{user} - Update user
     * DELETE /users/{user} - Delete user
     * (Note: show() method not exposed - uses edit to view)
     */
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});

