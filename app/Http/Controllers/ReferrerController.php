<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Customer;
use App\Models\Referrer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReferrerController extends Controller
{
    public function index()
    {


        // $referrers_summery = Job::with(['referrer']) ->get();
        // $rr= Referrer::with('job')->where('referrer_id','id')->get();
        // dd($rr );


        $referrers = Referrer::with('jobs')->orderBy('id', 'desc')->get();
        //dd($referrers->job);
        return view('referrer.index', compact('referrers'));
    }

    public function store(Request $request)
    {


        try {

            Referrer::create([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'nid' => $request->nid,
                'bank_name' => $request->bank_name,
                'bank_branch' => $request->bank_branch,
                'ac_no' => $request->ac_no,

            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Referrer Create Failed!');
        }
        return back()->with('success', 'Referrer Succesfully Created.');
    }

    public function update(Request $request, $id)
    {

        $referrer = Referrer::findOrFail($id);
        try {
            $referrer->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'nid' => $request->nid,
                'bank_name' => $request->bank_name,
                'bank_branch' => $request->bank_branch,
                'ac_no' => $request->ac_no,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Referrer Update Failed!');
        }
        return back()->with('success', 'Referrer Succesfully Updated.');
    }
}
