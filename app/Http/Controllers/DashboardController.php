<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = Job::orderBy('created_at','desc')->get();
        return view('dashboard')->with('Jobs', $data);
    }
}
