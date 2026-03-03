<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // On appelle la vue dashboard.blade.php
        return view('dashboard');
    }
}