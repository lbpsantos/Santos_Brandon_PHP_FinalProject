<?php

namespace App\Http\Controllers;

/**
 * HomeController displays the application dashboard
 * Shows welcome message and quick links for authenticated users
 */
class HomeController extends Controller
{
    /**
     * Display the home dashboard page
     * Retrieves current authenticated user data
     * 
     * @return \Illuminate\View\View The home dashboard view
     */
    public function index()
    {
        $user = auth()->user();

        return view('home.index', [
            'user' => $user,
        ]);
    }
}
