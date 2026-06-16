<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class MiddlewareTestController extends Controller
{
    public function authIndex()
    {
        return Inertia::render('test/AuthenticatedTestPage');
    }

    public function driverIndex()
    {
        return Inertia::render('test/DriverTestPage');
    }

    public function adminIndex()
    {
        return Inertia::render('test/AdminTestPage');
    }

    public function customerIndex()
    {
        return Inertia::render('test/CustomerTestPage');
    }
    
    public function login()
    {
        return Inertia::render('test/Login');
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        // test
        return match ($user['role']) {
            'admin' => redirect()->route('test.admin.index'),
            'driver' => redirect()->route('test.driver.index'),
            'customer' => redirect()->route('test.customer.index'),
            default => redirect()->route('test.auth.index'),
        };
    }
}
