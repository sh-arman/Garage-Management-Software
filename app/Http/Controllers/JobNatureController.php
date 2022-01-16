<?php

namespace App\Http\Controllers;

use App\Models\JobNature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class JobNatureController extends Controller
{
    public function index()
    {
        $jobNatures = JobNature::orderBy('created_at','desc')->get();
        return view('lookups.nature')->with('jobNatures',$jobNatures);
    }


    public function store(Request $request)
    {
        try {
            JobNature::create($request->all());
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Job Nature Create Failed!');
        }
        return back()->with('success','Job Nature Succesfully Created.');
    }

    public function update(Request $request, $id)
    {
        try {
            JobNature::findOrFail($id)->update([
                'name'=> $request->name,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Job Nature Update Failed!');
        }
        return back()->with('success','Job Nature Succesfully Updated.');
    }


    public function delete($id)
    {
        JobNature::findOrFail($id)->delete();
        return back()->with('success','Job Nature Succesfully Deleted.');
    }
}
