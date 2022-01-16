<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Note;
use App\Models\Vendor;
use App\Models\Vehicle;
use App\Models\Customer;
use App\Models\Quotation;
use App\Models\SparePart;
use App\Models\ThirdParty;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use Illuminate\Http\Request;
use App\Models\ServiceCharge;
use App\Models\ServiceCategory;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

// use Barryvdh\DomPDF\Facade as PDF;

class QuotationController extends Controller
{
    public function index()
    {
        $data = Quotation::orderBy('created_at', 'desc')->get();

        $data->load([
            'spareParts',
            'thirdParties',
            'serviceCharges',
            'job',
            'job.customer',
            'job.vehicle'
        ]);
        return view('quotations.index')->with('data', $data);
    }

    public function create()
    {
        $vehicle = Vehicle::orderBy('created_at', 'desc')->get();
        $job = Job::orderBy('created_at', 'desc')->get();
        $sparePart = SparePart::orderBy('created_at', 'desc')->get();
        $thridParty = ThirdParty::orderBy('created_at', 'desc')->get();
        $serviceCharge = ServiceCharge::orderBy('created_at', 'desc')->get();
        $vendors = Vendor::where('vendor_type', '0')->get();
        $notes = Note::where('category_id', 2)->get();
        return view('quotations.create')->with([
            'jobs'  => $job,
            'vehicles'  => $vehicle,
            'spareParts'  => $sparePart,
            'thridParties'  => $thridParty,
            'serviceCategories' => ServiceCategory::orderBy('created_at', 'desc')->get(),
            'serviceCharges'  => $serviceCharge,
            'vendors'  => $vendors,
            'notes' => $notes,
        ]);
    }

    public function store(Request $request)
    {
        //  dd($request->all());
        try {

            $data = [];
            if (!empty($request->note_id)) {
                for ($i = 0; $i < count($request->note_id); $i++) {
                    array_push($data, [
                        'note_id' => $request->note_id[$i]
                    ]);
                }
            }
            $quotation = Quotation::create([
                'job_id' => $request->job_id,
                'note_id' => json_encode($data),
                'quotation_discount' => $request->quotation_discount
            ]);
            //spare parts
            if (!empty($request->spare_part_id)) {
                foreach ($request->spare_part_id as $key => $spare_part_id) {
                    $quotation->spareParts()->attach($spare_part_id, [
                        'spare_part_quantity' => $request->spare_part_quantity[$key],
                        'spare_part_unitprice' => $request->spare_part_unitprice[$key],
                        'spare_part_amount' => $request->spare_part_amount[$key],
                        'spare_part_remarks' => $request->spare_part_remarks[$key]
                    ]);
                }
            }
            // third party
            // $quotation->thirdParties()->sync($request->third_party_id);
            if (!empty($request->third_party_id)) {
                foreach ($request->third_party_id as $key => $third_party_id) {
                    $quotation->thirdParties()->attach($third_party_id, [
                        'third_party_quantity' => $request->third_party_quantity[$key],
                        'third_party_unitprice' => $request->third_party_unitprice[$key],
                        'third_party_amount' => $request->third_party_amount[$key],
                        'third_party_remarks' => $request->third_party_remarks[$key]
                    ]);
                }
            }
            // service charge
            // $quotation->serviceCharges()->sync($request->service_charge_id);

            if (!empty($request->service_charge_id)) {
                foreach ($request->service_charge_id as $key => $service_charge_id) {
                    $quotation->serviceCharges()->attach($service_charge_id, [
                        'service_category_id' => $request->service_category_id[$key],
                        'service_charge_id' => $request->service_charge_id[$key],
                        'service_charge_amount' => $request->service_charge_amount[$key],
                        'service_charge_remarks' => $request->service_charge_remarks[$key]
                    ]);
                }
            }
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Quotation Create Failed!');
        }
        return redirect('quotation')->with('success', 'Quotation Succesfully Created.');
    }


    public function edit($id)
    {
        $datas = Quotation::where('id', '=', $id)->with([
            'spareParts',
            'thirdParties',
            'serviceCharges',
            'job',
            'job.customer',
            'job.vehicle'
        ])->first();

        return view('quotations.edit')->with([
            'datas' => $datas,
            'serviceCategories' => ServiceCategory::orderBy('created_at', 'desc')->get(),
            'jobs'  => Job::orderBy('created_at', 'desc')->get(),
            'vehicles'  => Vehicle::orderBy('created_at', 'desc')->get(),
            'spareParts'  => SparePart::orderBy('created_at', 'desc')->get(),
            'thridParties'  => ThirdParty::orderBy('created_at', 'desc')->get(),
            'serviceCharges'  => ServiceCharge::orderBy('created_at', 'desc')->get(),
            'vendors'  => Vendor::where('vendor_type', '0')->get(),
            'notes' => Note::where('category_id', 2)->get(),
         ]);
    }


    // public function edit(Request $request)
    // {
    //     // dd($request->id);
    //     $datas = Quotation::findOrFail($request->id)->with([
    //         'spareParts',
    //         'thirdParties',
    //         'serviceCharges',
    //         'job',
    //         'job.customer',
    //         'job.vehicle'
    //     ])->first();
    //     // dd($datas);

    //     return view('quotations.edit')->with([
    //         'datas' => $datas,
    //         'serviceCategories' => ServiceCategory::orderBy('created_at', 'desc')->get(),
    //         'jobs'  => Job::orderBy('created_at', 'desc')->get(),
    //         'vehicles'  => Vehicle::orderBy('created_at', 'desc')->get(),
    //         'spareParts'  => SparePart::orderBy('created_at', 'desc')->get(),
    //         'thridParties'  => ThirdParty::orderBy('created_at', 'desc')->get(),
    //         'serviceCharges'  => ServiceCharge::orderBy('created_at', 'desc')->get(),
    //         'vendors'  => Vendor::where('vendor_type', '0')->get(),
    //         'notes' => Note::where('category_id', 2)->get(),
    //     ]);
    // }



    public function update(Request $request, $id)
    {
        try {
            $data = [];
            if (!empty($request->note_id)) {

                for ($i = 0; $i < count($request->note_id); $i++) {
                    array_push($data, [
                        'note_id' => $request->note_id[$i]
                    ]);
                }
            }
            $quotation = Quotation::findOrFail($id);
            $quotation->update([
                'job_id' => $request->job_id,
                'note_id' => json_encode($data),
                'quotation_discount' => $request->quotation_discount
            ]);


            //spare parts
            if (!empty($request->spare_part_id)) {
                $formedData = [];

                foreach ($request->spare_part_id as $key => $spare_part_id) {
                    $formedData[$spare_part_id] = [
                        'spare_part_quantity' => $request->spare_part_quantity[$key],
                        'spare_part_unitprice' => $request->spare_part_unitprice[$key],
                        'spare_part_amount' => $request->spare_part_amount[$key],
                        'spare_part_remarks' => $request->spare_part_remarks[$key],
                    ];
                }

                $quotation->spareParts()->sync($formedData);
            }


            // third party
            if (!empty($request->third_party_id)) {
                $formedData = [];

                foreach ($request->third_party_id as $key => $third_party_id) {
                    $formedData[$third_party_id] = [
                        'third_party_quantity' => $request->third_party_quantity[$key],
                        'third_party_unitprice' => $request->third_party_unitprice[$key],
                        'third_party_amount' => $request->third_party_amount[$key],
                        'third_party_remarks' => $request->third_party_remarks[$key],
                    ];
                }

                $quotation->thirdParties()->sync($formedData);
            }

            // service charge
            if (!empty($request->service_charge_id)) {
                $formedData = [];

                foreach ($request->service_charge_id as $key => $service_charge_id) {
                    $formedData[$service_charge_id] = [
                        'service_category_id' => $request->service_category_id[$key],
                            // 'service_charge_id' => $request->service_charge_id[$key],
                            'service_charge_amount' => $request->service_charge_amount[$key],
                            'service_charge_remarks' => $request->service_charge_remarks[$key],
                    ];
                }

                $quotation->serviceCharges()->sync($formedData);
            }

            $quotation->save();


        } catch (\Throwable $th) {
            Log::error($th->getLine() . ' ' . $th->getMessage());
            return back()->with('warning', 'Quotation Update Failed!');
        }
        return redirect('quotation')->with('success', 'Quotation Succesfully Updated.');
    }

    public function show($id)
    {
        $data = Quotation::where('id', '=', $id)->first();

        return view('quotations.show')->with(
            'data',
            $data->load([
                'spareParts',
                'thirdParties',
                'serviceCharges',
                'job',
                'job.customer',
                'job.vehicle'
            ])
        );
    }

    public function customer_invoice($id)
    {
        $data = Quotation::where('id', '=', $id)->first();

        return view('quotations.customer_invoice')->with(
            'data',
            $data->load([
                'spareParts',
                'thirdParties',
                'serviceCharges',
                'job',
                'job.customer',
                'job.vehicle'
            ])
        );
    }

    public function office_invoice($id)
    {
        $data = Quotation::where('id', '=', $id)->first();

        return view('quotations.office_invoice')->with(
            'data',
            $data->load([
                'spareParts',
                'thirdParties',
                'serviceCharges',
                'job',
                'job.customer',
                'job.vehicle'
            ])
        );
    }

    public function both_invoice($id)
    {
        $data = Quotation::where('id', '=', $id)->first();

        return view('quotations.both_invoice')->with(
            'data',
            $data->load([
                'spareParts',
                'thirdParties',
                'serviceCharges',
                'job',
                'job.customer',
                'job.vehicle'
            ])
        );
    }
}
