<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\ThirdPartys\ThirdPartyRequest;
use App\Models\ThirdParty;
use App\Models\Vendor;

class ThirdPartyController extends Controller
{
    public function index()
    {
        $vendors = Vendor::where('vendor_type','topgear')->orWhere('vendor_type','thirdparty')->orderBy('created_at','desc')->get();
        $thirdParties = ThirdParty::orderBy('created_at','desc')->get();
        return view('third_partys.index')->with([
           'thirdParties'  => $thirdParties,
           'vendors'   => $vendors
        ]);
    }


    public function store(Request $request)
    {
        // dd($request->all());
        try {
            ThirdParty::create($request->all());
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Third Party Create Failed!');
        }
        return back()->with('success','Third Party Succesfully Created.');
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        try {
            ThirdParty::findOrFail($id)->update([
                'vendor_id'=> $request->vendor_id,
                'description'=> $request->description,
                'amount'=> $request->amount,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Third Party Update Failed!');
        }
        return back()->with('success','Third Party Succesfully Updated.');
    }


    public function delete($id)
    {
        ThirdParty::findOrFail($id)->delete();
        return back()->with('success','Third Party Succesfully Deleted.');
    }
}
