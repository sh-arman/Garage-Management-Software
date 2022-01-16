<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Customer;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Vehicle\VehicleRequest;

class VehicleController extends Controller
{
    public function index()
    {
        $Vehicle = Vehicle::with(['brand','brand.models'])-> orderBy('created_at','desc')->get();
        $Customer = Customer::orderBy('created_at','desc')->get();
        $VehicleBrand = VehicleBrand::with('models')->orderBy('created_at','desc')->get();
        // $VehicleModel = VehicleModel::orderBy('created_at','desc')->get();
        // dd($VehicleBrand);
        return view('vehicle.vehicle')->with([
           'Vehicles'  => $Vehicle,
           'Customers'  => $Customer,
           'VehicleBrands'  => $VehicleBrand,
        //    'VehicleModels'  => $VehicleModel,
        ]);
    }


    public function store(Request $request)
    {
        // dd($request->all());
        try {
            Vehicle::create([
                'customer_id'=> $request->customer_id,
                'brand_id'=> $request->brand_id,
                'model_id'=> $request->model_id,
                'year'=> $request->year,
                'seats'=> $request->seats,
                'colour'=> $request->colour,
                'body_style'=> $request->body_style,
                'vehicle_type'=> $request->vehicle_type,
                'fuel_type'=> $request->fuel_type,
                'cc'=> $request->cc,
                'metro'=> $request->metro,
                'serial'=> $request->serial,
                'number_plate'=> $request->number_plate,
                'registration_number'=> $request->metro.'-'.$request->serial.'-'.$request->number_plate,
                'chesis_number'=> $request->chesis_number,
                'engine_number'=> $request->engine_number,
                'country_origin' => $request->country_origin,

                // 'odo'=> $request->odo,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Vehicle Create Failed!');
        }
        return back()->with('success','Vehicle Succesfully Created.');
    }

    public function update(Request $request, $id)
    {
                // dd($request->all());

        try {
            Vehicle::findOrFail($id)->update([
                'customer_id'=> $request->customer_id,
                // 'brand_id'=> $request->brand_id,
                // 'model_id'=> $request->model_id,
                'year'=> $request->year,
                'seats'=> $request->seats,
                'colour'=> $request->colour,
                'body_style'=> $request->body_style,
                'vehicle_type'=> $request->vehicle_type,
                'fuel_type'=> $request->fuel_type,
                'cc'=> $request->cc,
                'metro'=> $request->metro,
                'serial'=> $request->serial,
                'number_plate'=> $request->number_plate,
                'registration_number'=> $request->metro.'-'.$request->serial.'-'.$request->number_plate,
                'chesis_number'=> $request->chesis_number,
                'engine_number'=> $request->engine_number,
                'country_origin' => $request->country_origin,
                // 'odo'=> $request->odo,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Vehicle Update Failed!');
        }
        return back()->with('success','Vehicle Succesfully Updated.');
    }

    public function brand_model($brand_id)
    {
        //return $brand_id;
        $models = VehicleModel::with('brand')->where('vehicle_brand_id', $brand_id)->orderBy('id', 'desc')->get();
        return response()->json(['success' => true, 'data' => $models]);
    }


    public function delete($id)
    {
        Vehicle::findOrFail($id)->delete();
        return back()->with('success','Vehicle  Succesfully Deleted.');
    }
}
