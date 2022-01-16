<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\SparePart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\SparePartRequest;

class SparePartController extends Controller
{
    public function index()
    {
        $parts = SparePart::orderBy('created_at','desc')->get();
        $vendors = Vendor::where('vendor_type','topgear')->orWhere('vendor_type','sparepart')->orderBy('created_at','desc')->get();
        return view('spare_parts.index')->with([
            'parts' => $parts,
            'vendors' => $vendors,
        ]);
    }


    public function store(Request $request)
    {

        $this->validate($request,[
            'name'=>'required',
        ]);

        try {
            SparePart::create($request->all());
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Spare Parts Create Failed!');
        }
        return back()->with('success','Spare Parts Succesfully Created.');
    }

    public function update(Request $request, $id)
    {
        $customer = SparePart::findOrFail($id);
        try {
            $customer->update([
                // 'code_no'=> $request->code_no,
                'name'=> $request->name,
                'price'=> $request->price,
                'vendor_id'=> $request->vendor_id,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Spare Parts Update Failed!');
        }
        return back()->with('success','Spare Parts Succesfully Updated.');
    }


    public function delete($id)
    {
        SparePart::findOrFail($id)->delete();
        return back()->with('success','Spare Parts Succesfully Deleted.');
    }
}
