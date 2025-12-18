<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    // Main router: if user logged in -> dashboard, else -> login
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }
        return redirect()->route('login');
    }

}
