<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;


class LoginController extends Controller
{
    public function login()
    {
        return Inertia::render('Login');
    }

    public function dashboard()
    {
        return Inertia::render('Dashboard');
    }
}
