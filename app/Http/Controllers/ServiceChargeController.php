<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceCharge;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\ServiceCharge\ServiceChargeRequest;

class ServiceChargeController extends Controller
{
    public function index()
    {
        return view('service_charges.index')->with([
            'serviceCategories' => ServiceCategory::orderBy('created_at','desc')->get(),
            'ServiceCharges' =>  ServiceCharge::orderBy('created_at','desc')->get()
        ]);
    }


    public function store(Request $request)
    {
        // dd($request->all());
        try {
            ServiceCharge::create($request->all());
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Service Charge Create Failed!');
        }
        return back()->with('success','Service Charge  Succesfully Created.');
    }

    public function update(Request $request, $id)
    {
        try {
            ServiceCharge::findOrFail($id)->update([
                'service_category_id'=> $request->service_category_id,
                'description'=> $request->description,
                'code'=> $request->code,
                // 'amount'=> $request->amount,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Service Charge  Update Failed!');
        }
        return back()->with('success','Service Charge  Succesfully Updated.');
    }


    public function delete($id)
    {
        ServiceCharge::findOrFail($id)->delete();
        return back()->with('success','Service Charge  Succesfully Deleted.');
    }
}
