<?php

namespace App\Http\Controllers;

use App\Models\GatePass;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GatePassController extends Controller
{
    public function index()
    {
        $gatepass = GatePass::with('job')->orderBy('created_at', 'desc')->get();
        return view('gatepass.index')->with('gatepasses', $gatepass);
    }

    public function create()
    {
        $jobs = Job::orderBy('created_at', 'desc')->get();
        return view('gatepass.create')->with('jobs', $jobs);
    }

    public function store(Request $request)
    {
        $this->validate($request,[
            'job_id'  => 'required',
            'payment' => 'required'
        ]);

        try {
            GatePass::create([
                'job_id' => $request->job_id,
                'payment' => $request->payment,
                'outtime' => date("Y-m-d h:i:s", strtotime($request->outtime)),
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Failed!');
        }
        return redirect()->route('gatepass')->with('success', 'Success!.');
    }

    public function posPrint($id)
    {
        $gatepass = GatePass::with('job')->where('id', '=', $id)->first();
        return view('gatepass.show_pos', compact('gatepass'));
    }
}
