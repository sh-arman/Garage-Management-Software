<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplainSubCategory;
use Illuminate\Support\Facades\Log;

class ComplainSubCategoryController extends Controller
{
    // public function index()
    // {
    //     $categories = ComplainCategory::all();
    //     if(request()->ajax()) {
    //         $res = [];

    //         foreach ($categories as $category) {
    //             array_push($res, [
    //                 'id' => $category->id,
    //                 'name' => $category->name,
    //             ]);
    //         }
    //         return response()->json($res, 200);
    //     }
    //     // return the view here
    // }

    public function store(Request $request)
    {
        // dd($request->all());
        try{
            ComplainSubCategory::create([
                'name'=> $request->name,
                'complain_category_id'=> $request->complain_category_id
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Failed!');
        }
        return back()->with('success', 'Suceess!');
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        try {
            ComplainSubCategory::findOrFail($id)->update([
                'name'=> $request->name,
                'complain_category_id'=> $request->complain_category_id
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Update Failed.');
        }
        return back()->with('success','Update Success.');
    }

    public function delete($id)
    {
        ComplainSubCategory::findOrFail($id)->delete();
        return back()->with('success',' Deleted.');
    }
}
