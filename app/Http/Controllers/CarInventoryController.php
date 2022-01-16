<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\CarPart;
use App\Models\CarInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CarInventoryController extends Controller
{
    public function index()
    {

        $jobs = Job::join('car_inventories', 'jobs.id', '=', 'car_inventories.job_id')
            ->select(['car_inventories.*', 'jobs.*'])->groupBy('job_id')->get();

        return view('inventories.index')->with([
            'jobs' => $jobs,
        ]);
    }

    public function print($id)
    {

        $job = Job::join('car_inventories', 'jobs.id', 'car_inventories.job_id')
            ->join('customers', 'customers.id', 'jobs.customer_id')
            ->join('vehicles', 'vehicles.id', 'jobs.vehicle_id')
            ->select([
                'jobs.*',
            ])
            ->where('job_id', $id)
            ->groupBy('job_id')->get();

        return view('inventories.car_inventory_print', compact('job'));
    }

    public function create()
    {
        $jobs = Job::with(['carInventories'])->orderBy('id', 'desc')->get();
        $carparts = CarPart::orderBy('id', 'desc')->get();

        return view('inventories.car_inventory_create')->with([
            'jobs' => $jobs,
            'carparts' => $carparts,
        ]);
    }

    public function store(Request $request)
    {
        //dd($request->all());

        if (isset($request->jobs_id)) {
            CarInventory::where('job_id', $request->jobs_id)->delete();
        } else {
            $carInv = CarInventory::where('job_id', $request->job_id)->get();
            if (count($carInv) != 0) {
                return redirect()->route("car_inventory")->with('warning', 'You have exiting car inventory. Please edit it.');

            }
        }

        try {
            $car_part_ids = $request->car_part_id;

            for ($i = 0; $i < count($car_part_ids); $i++) {
                $requestQtyName =  'quantity_' . $car_part_ids[$i];
                CarInventory::create([
                    "job_id" => isset($request->jobs_id) ? $request->jobs_id : $request->job_id,
                    "car_part_id" => $car_part_ids[$i],
                    "qty" => $request->$requestQtyName,
                ]);
            }
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Car Inventory Creation Failed.');
        }
        return redirect()->route('car_inventory')->with('success', 'Car Inventory Creation Success.');
    }

    public function edit($id)
    {

        $jobs = Job::with(['carInventories'])->orderBy('id', 'desc')->get();
        $carparts = CarPart::orderBy('id', 'desc')->get();
        $cart_inv_arr = [];
        $job_id = '';
        if (!empty($jobs)) {
            foreach ($jobs as $job) {
                $job_id = $job->id;
                foreach ($job->carInventories as $inv) {
                    $cart_inv_arr[$inv->car_part_id] = $inv->qty;
                }
            }
        }

        return view('inventories.car_inventory_edit')->with([
            'jobs' => $jobs,
            'carparts' => $carparts,
            'cart_inv_arr' => $cart_inv_arr,
            'job_id' => $job_id
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            CarInventory::findOrFail($id)->update([
                'car_part_name' => $request->car_part_name,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Car Inventory Update Failed.');
        }
        return back()->with('success', 'Car Inventory Update Success.');
    }


    public function delete($id)
    {
        CarInventory::findOrFail($id)->delete();
        return back()->with('success', 'Car Receive Deleted.');
    }
}
