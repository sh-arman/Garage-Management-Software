<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(){

        $customer= Customer::all();
        return view('jobs.test')->with([
          'customers' => $customer
        ]);
    }
}
