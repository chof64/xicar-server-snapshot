<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class MiddlewareTestController extends Controller
{
    public function authIndex()
    {
        return Inertia::render('AuthenticatedTestPage');
    }

    public function driverIndex()
    {
        return Inertia::render('DriverTestPage');
    }

    public function adminIndex()
    {
        return Inertia::render('AdminTestPage');
    }

    public function customerIndex()
    {
        return Inertia::render('CustomerTestPage');
    }
}
