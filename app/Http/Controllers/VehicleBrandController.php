<?php

namespace App\Http\Controllers;

use App\Models\VehicleBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\VehicleBrand\VehicleBrandRequest;

class VehicleBrandController extends Controller
{
    public function index()
    {
        $VehicleBrand = VehicleBrand::orderBy('created_at','desc')->get();
        return view('vehicle.brand')->with('VehicleBrands',$VehicleBrand);
    }


    public function store(VehicleBrandRequest $request)
    {

        $this->validate($request,[
            'name'=>'required|unique:vehicle_brands',
        ]);

        try {
            VehicleBrand::create($request->validated());
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Vehicle Brand Create Failed!');
        }
        return back()->with('success','Vehicle Brand Succesfully Created.');
    }

    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'name'=>'required|unique:vehicle_brands,name',
        ]);
        try {
            VehicleBrand::findOrFail($id)->update([
                'name'=> $request->name,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Vehicle Brand Update Failed!');
        }
        return back()->with('success','Vehicle Brand Succesfully Updated.');
    }


    public function delete($id)
    {
        VehicleBrand::findOrFail($id)->delete();
        return back()->with('success','Vehicle Brand Succesfully Deleted.');
    }
}
