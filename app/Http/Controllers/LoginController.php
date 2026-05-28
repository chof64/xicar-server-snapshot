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

    public function dashboard(Request $request)
    {
        $user = $request->user();

        return match ($user['role']) {
            'admin' => redirect()->route('test.admin.index'),
            'driver' => redirect()->route('test.driver.index'),
            'customer' => redirect()->route('test.customer.index'),
            default => redirect()->route('test.auth.index'),
        };
    }
}
