<?php

namespace App\Http\Controllers;

use App\Models\CarPart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CarPartController extends Controller
{
    public function index()
    {
        $carparts = CarPart::orderBy('id','desc')->get();
        return view('lookups.car_part')->with('carparts', $carparts);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        try {
            CarPart::create([
                'car_part_name' => $request->car_part_name,
            ]);

        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Car Part Creation Failed.');
        }
        return back()->with('success','Car Part Creation Success.');
    }

    public function update(Request $request, $id)
    {
        try {
            CarPart::findOrFail($id)->update([
                'car_part_name' => $request->car_part_name,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Car Part Update Failed.');
        }
        return back()->with('success','Car Part Update Success.');
    }


    public function delete($id)
    {
        CarPart::findOrFail($id)->delete();
        return back()->with('success','Car Part Deleted.');
    }
}
