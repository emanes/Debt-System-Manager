<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        dd(config(globals.ACTION_TYPES));

        return inertia('User/Dashboard');
    }
}
