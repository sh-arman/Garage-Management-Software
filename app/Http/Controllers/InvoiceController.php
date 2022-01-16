<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Note;
use App\Models\Invoice;
use App\Models\Vehicle;
use App\Models\SparePart;
use App\Models\ThirdParty;
use Illuminate\Http\Request;
use App\Models\ServiceCharge;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices =Invoice::with(['job','job.customer','job.vehicle'])->get();
        // dd($invoices);
        // foreach($invoices as $invo ){
        //     foreach($invo->job as $i)

        //     dd($invo->job->customer->name);
        // }
        //dd($invoices);
        return view('invoices.index',compact('invoices'));
    }

    public function create()
    {
        $vehicle = Vehicle::orderBy('created_at', 'desc')->get();
        $job = Job::orderBy('created_at', 'desc')->get();
        $serviceCharge = ServiceCharge::orderBy('created_at', 'desc')->get();
        $notes = Note::where('category_id', 2)->get();
        return view('invoices.create')->with([
            'jobs'  => $job,
            'vehicles'  => $vehicle,
            'serviceCharges'  => $serviceCharge,
            'notes' => $notes,
            'serviceCategories' => ServiceCategory::orderBy('created_at','desc')->get(),
        ]);
    }

    public function store(Request $request)
    {
        //dd($request->all());
        try {
            $service_id = [];
            for ($i = 0; $i < count($request->service_charge_id); $i++) {
                array_push($service_id, [
                    // 'service_category_id' => $request->service_category_id[$i],
                    "service_charge_id" => $request->service_charge_id[$i],
                    'remarks' => $request->service_charge_remarks[$i],
                    'amount' => $request->service_charge_amount[$i]
                ]);
            }

            $notes = [];
            for ($i = 0; $i < count($request->note_id); $i++) {
                array_push($notes, [
                    'note_id' => $request->note_id[$i]
                ]);
            }

            $invoice = Invoice::create([
                'job_id' => $request->job_id,
                //'service_category_id' => json_encode($service_id),
                'service_charge_id' => json_encode($service_id),
                'note_id' => json_encode($notes),
                'invoice_discount' => $request->invoice_discount,
            ]);

        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Failed.');
        }
        return redirect(route('invoice'))->with('success', 'Success.');
    }

    public function print($id)
    {
        //  $job = Job::with(['complains','complains.complainSubCategory','complains.complainSubCategory.complainCategory'])->where('id', '=', $id)->first();
        $invoice =Invoice::with(['job','job.customer','job.vehicle'])->where('id',$id)->first();
        //    dd($invoice->job->customer->name);
        return view('invoices.print',compact('invoice'));
    }
}
