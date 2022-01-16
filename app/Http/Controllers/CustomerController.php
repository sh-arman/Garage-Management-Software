<?php

namespace App\Http\Controllers;

use Session;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Customer\CustomerRequest;

class CustomerController extends Controller
{

    public function index()
    {
        $customer = Customer::orderBy('created_at','desc')->get();
        return view('customers.index')->with('customers', $customer);
    }


    public function store(Request $request)
    {
        //  dd($request->is_company);

        try {

            Customer::create([
                'name'=> $request->name,
                'phone'=> $request->phone,
                'email'=> $request->email,
                'gender'=> $request->gender,
                'address'=> $request->address,
                'is_company'=> $request->is_company,
                // 'is_company' => isset($request->is_company[0]) ? 1 : 0,
                'company_name'=> $request->company_name,
                'company_owner'=> $request->company_owner,
                'contact_number'=> $request->contact_number,
                'compnay_address'=> $request->compnay_address,
                'contact_person_name'=> $request->contact_person_name,
                'contact_person_phone'=> $request->contact_person_phone,
              ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Customer Create Failed!');
        }
        return back()->with('success','Customer Succesfully Created.');
    }


    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        try {
            $customer->update([
                'name'=> $request->name,
                'phone'=> $request->phone,
                'email'=> $request->email,
                'gender'=> $request->gender,
                'address'=> $request->address,
                // 'is_company'=> $request->is_company,
                'is_company' => isset($request->is_company[0]) ? 1 : 0,
                'company_name'=> $request->company_name,
                'company_owner'=> $request->company_owner,
                'contact_number'=> $request->contact_number,
                'compnay_address'=> $request->compnay_address,
                'contact_person_name'=> $request->contact_person_name,
                'contact_person_phone'=> $request->contact_person_phone,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Customer Update Failed!');
        }
        return back()->with('success','Customer Succesfully Updated.');
    }


    public function delete($id)
    {
        Customer::findOrFail($id)->delete();
        return back()->with('success','Customer Succesfully Deleted.');
    }

}
