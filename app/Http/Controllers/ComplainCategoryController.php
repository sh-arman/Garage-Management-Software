<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplainCategory;
use App\Models\ComplainSubCategory;
use Illuminate\Support\Facades\Log;

class ComplainCategoryController extends Controller
{
    public function index()
    {
        $categories = ComplainCategory::all();
        if(request()->ajax()) {
            $res = [];

            foreach ($categories as $category) {
                array_push($res, [
                    'id' => $category->id,
                    'name' => $category->name,
                ]);
            }
            return response()->json($res, 200);
        }
        // return the view here
    }

    public function create()
    {
        return view('lookups.complain_category')->with([
            'complainCategories' => ComplainCategory::orderBy('id','desc')->get(),
            'complainSubCategories' => ComplainSubCategory::with('complainCategory')->orderBy('id','desc')->get(),
        ]);
    }


    public function store(Request $request)
    {
        try{
            ComplainCategory::create([
                'name'=> $request->name,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Failed!');
        }
        return back()->with('success', 'Suceess!');
    }

    public function update(Request $request, $id)
    {
        try {
            ComplainCategory::findOrFail($id)->update([
                'name'=> $request->name,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Update Failed.');
        }
        return back()->with('success','Update Success.');
    }

    public function delete($id)
    {
        ComplainCategory::findOrFail($id)->delete();
        return back()->with('success',' Deleted.');
    }


    public function show(ComplainCategory $complainCategory)
    {
        if(request()->ajax()) {
            $res = [];
            foreach ($complainCategory->complainSubCategories as $complainSubCategory) {
                array_push($res, [
                    'id' => $complainSubCategory->id,
                    'name' => $complainSubCategory->name,
                ]);
            }
            return response()->json($res, 200);
        }
    }
}
