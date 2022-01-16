<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Log;

class ServiceCategoryController extends Controller
{
    public function index()
    {
        $serviceCategories = ServiceCategory::orderBy('created_at','desc')->get();

        if(request()->ajax()) {
            $res = [];

            foreach ($serviceCategories as $category) {
                array_push($res, [
                    'id' => $category->id,
                    'name' => $category->name,
                ]);
            }
            return response()->json($res, 200);
        }

        return view('lookups.service_category')->with('serviceCategories',$serviceCategories);
    }

    public function show(ServiceCategory $serviceCategory)
    {
        if(request()->ajax()) {
            $res = [];
            foreach ($serviceCategory->serviceCharges as $serviceCharge) {
                array_push($res, [
                    'id' => $serviceCharge->id,
                    'name' => $serviceCharge->description,
                ]);
            }
            return response()->json($res, 200);
        }
    }


    public function store(Request $request)
    {
        // dd($request->all());
        try {
            ServiceCategory::create($request->all());
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Service Category Create Failed!');
        }
        return back()->with('success','Service Category Succesfully Created.');
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        try {
            ServiceCategory::findOrFail($id)->update([
                'name'=> $request->name,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Service Category Update Failed!');
        }
        return back()->with('success','Service Category Succesfully Updated.');
    }


    public function delete($id)
    {
        ServiceCategory::findOrFail($id)->delete();
        return back()->with('success','Service Category Succesfully Deleted.');
    }
}
