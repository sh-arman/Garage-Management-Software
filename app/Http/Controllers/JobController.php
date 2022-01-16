<?php

namespace App\Http\Controllers;


use App\Models\Job;
use App\Models\Note;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Customer;
use App\Models\Referrer;
use App\Models\JobNature;
use App\Models\Quotation;
use App\Models\SparePart;
use App\Models\ThirdParty;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use FontLib\Table\Type\name;
use Illuminate\Http\Request;
use App\Models\ServiceCharge;

use Illuminate\Support\Carbon;
use App\Models\ComplainCategory;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Job\JobRequest;

class JobController extends Controller
{
    public function index()
    {
        $data = Job::with('customer','vehicle')->orderBy('id', 'desc')->get();

        //dd($data);
        //dd($data[0]->vehicle->registration_number);
        return view('jobs.index', compact('data'));
    }

    public function create()
    {
        //  dd(Job::all()->where('id',7));
        $Customer = Customer::orderBy('id', 'desc')->get();
        $Vehicle = Vehicle::orderBy('id', 'desc')->get();
        $VehicleBrand = VehicleBrand::orderBy('created_at', 'desc')->get();
        $VehicleModel = VehicleModel::orderBy('created_at', 'desc')->get();

        $SparePart = SparePart::orderBy('created_at', 'desc')->get();
        $thridParty = ThirdParty::orderBy('created_at', 'desc')->get();
        $ServiceCharge = ServiceCharge::orderBy('created_at', 'desc')->get();
        $jobNature = JobNature::orderBy('created_at', 'desc')->get();
        $category = ComplainCategory::all();
        $notes = Note::where('category_id', 1)->get();
        // $user = User::all();
        $referrers = Referrer::orderBy('id', 'desc')->get();



        //Job_Card_No
        $month = date("m");
        $max_rec_id = DB::select(DB::raw("select count(*) max_job_id from jobs where month(created_at) = $month"));
        if ($max_rec_id[0]->max_job_id == 0) {
            $max_job_id = $max_rec_id[0]->max_job_id < 10 ? "0" . $max_rec_id[0]->max_job_id + 1 : $max_rec_id[0]->max_job_id + 1;
        } else {
            $max_job_id = $max_rec_id[0]->max_job_id < 10 ? "0" . $max_rec_id[0]->max_job_id + 1 : $max_rec_id[0]->max_job_id + 1;
        }
        $job_card_no = "TG" . "-" . date("ym") . $max_job_id;

        return view('jobs.create')->with([
            'job_card_no' => $job_card_no,
            'Customers'  => $Customer,
            'Vehicles'  => $Vehicle,
            'VehicleBrands'  => $VehicleBrand,
            'VehicleModels'  => $VehicleModel,
            'SpareParts'  => $SparePart,
            'thridParties'  => $thridParty,
            'ServiceCharges'  => $ServiceCharge,
            'categories' => $category,
            'jobNatures' => $jobNature,
            'notes' => $notes,
            'referrers' => $referrers,
        ]);
    }

    public function store(Request $request)
    {
        $this->validate($request,[
            'customer_id' => 'required',
            'vehicle_id'  => 'required',
            'odo'         => 'required|numeric',
            'job_nature_id' => 'nullable',
        ]);

        try {
           // dd($request->odo);
            $month = date("m");
            $max_rec_id = DB::select(DB::raw("select count(*) max_job_id from jobs where month(created_at) = $month"));
            if ($max_rec_id[0]->max_job_id == 0) {
                $max_job_id = $max_rec_id[0]->max_job_id < 10 ? "0" . $max_rec_id[0]->max_job_id + 1 : $max_rec_id[0]->max_job_id + 1;
            } else {
                $max_job_id = $max_rec_id[0]->max_job_id < 10 ? "0" . $max_rec_id[0]->max_job_id + 1 : $max_rec_id[0]->max_job_id + 1;
            }
            $job_card_no = "TG" . "-" . date("ym") . $max_job_id;

            $jobnatures = [];
            if($request->job_nature_id !==NULL){
                for ($i = 0; $i < count($request->job_nature_id); $i++) {
                    array_push($jobnatures, [
                        'job_nature_id' => $request->job_nature_id[$i]
                    ]);
                }
            }


            $notes = [];
            if(!empty($request->note_id)){
                for ($i = 0; $i < count($request->note_id); $i++) {
                    array_push($notes, [
                        'note_id' => $request->note_id[$i]
                    ]);
                }
            }

            $job = Job::create([
                "job_card_no" => $job_card_no,
                "customer_id" => $request->customer_id,
                "vehicle_id" => $request->vehicle_id,
                'intime' => date("Y-m-d h:i:s", strtotime($request->intime)),
                "customer_signature" => $request->customer_signature,
                "technical_signature" => $request->technical_signature,
                "service_advisor_signature" => $request->service_advisor_signature,
                "approved_signature" => $request->approved_signature,
                "odo" => $request->odo,
                "job_nature_id" => json_encode($jobnatures),
                "note_id" => json_encode($notes),
                "referrer_id" =>$request->referrer_id,

            ]);

            // dd($job);

            $complain_sub_category_ids = $request->subCategory_id;
            $remarks = $request->remark;

            for ($i = 0; $i < count($complain_sub_category_ids); $i++) {
                $job->complains()->create([
                    "complain_sub_category_id" => $complain_sub_category_ids[$i],
                    "job_id" =>  $request->job_id,
                    "remarks" => $remarks[$i],
                ]);
            }
            // if ($request->user_id) {
            //     $job->referrer()->create([
            //         "user_id" => $request->user_id,
            //         "job_id" =>  $request->job_id,
            //     ]);
            // }


            // dd($job);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Failed.');
        }
        return redirect(route('job'))->with('success', 'Success.');
    }

    public function customer_vehicle($cust_id)
    {
        $vehicle = Vehicle::with('brand')->where('customer_id', $cust_id)->orderBy('id', 'desc')->get();
        return response()->json(['success' => true, 'data' => $vehicle]);
    }

    public function print($id)
    {
        //  $job = Job::with(['complains','complains.complainSubCategory','complains.complainSubCategory.complainCategory'])->where('id', '=', $id)->first();
        $job = Job::where('id', '=', $id)->first();
        //$pdf = PDF::loadView('jobs.show', ['data' => $job]);
        //return $pdf->stream();//download('jobscard.pdf');

        //dd($job->customer->name);
        return view('jobs.show')->with('data', $job);
    }
}
