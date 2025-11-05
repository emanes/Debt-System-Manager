<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        //xdd(config(globals.ACTION_TYPES));

        return inertia('User/Dashboard');
    }
}
