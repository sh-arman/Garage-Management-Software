@extends('layouts.main')

@section('title', 'Dashboard | Top Gear Auto Service BD Ltd')

@section('content')


    <div class="row ">

        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <div class="card">
                <div class="card-statistic-4">
                    <div class="align-items-center justify-content-between">
                        <div class="row ">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                <div class="card-content">
                                    <h5 class="font-15">Total Jobs</h5>
                                    <h2 class="mb-3 font-18">
                                        @php
                                            $jobs = \App\Models\Job::count();
                                            echo $jobs;
                                        @endphp
                                    </h2>

                                </div>

                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                <div class="banner-img">
                                    <img src="{{ asset('assets/img/banner/1.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('job_create') }}" class="btn btn-primary m-1"><i class="fas fa-plus"></i></a>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <div class="card">
                <div class="card-statistic-4">
                    <div class="align-items-center justify-content-between">
                        <div class="row ">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                <div class="card-content">
                                    <h5 class="font-15"> Customers</h5>
                                    <h2 class="mb-3 font-18">
                                        @php
                                            $customers = \App\Models\Customer::count();
                                            echo $customers;
                                        @endphp
                                    </h2>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                <div class="banner-img">
                                    <img src="{{ asset('assets/img/banner/2.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('customer') }}" class="btn btn-primary m-1"><i class="fas fa-plus"></i> </a>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <div class="card">
                <div class="card-statistic-4">
                    <div class="align-items-center justify-content-between">
                        <div class="row ">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                <div class="card-content">
                                    <h5 class="font-15">Vechicle</h5>
                                    <h2 class="mb-3 font-18">
                                        @php
                                            $Vechicle = \App\Models\Vehicle::count();
                                            echo $Vechicle;
                                        @endphp
                                    </h2>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                <div class="banner-img">
                                    <img src="{{ asset('assets/img/banner/3.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('vehicle') }}" class="btn btn-primary m-1"><i class="fas fa-plus"></i></a>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <div class="card">
                <div class="card-statistic-4">
                    <div class="align-items-center justify-content-between">
                        <div class="row ">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                <div class="card-content">
                                    <h5 class="font-15">Quotation</h5>
                                    <h2 class="mb-3 font-18">
                                        @php
                                            $Quotation = \App\Models\Quotation::count();
                                            echo $Quotation;
                                        @endphp
                                    </h2>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                <div class="banner-img">
                                    <img src="{{ asset('assets/img/banner/1.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('quotation_create') }}" class="btn btn-primary m-1"><i class="fas fa-plus"></i></a>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <div class="card">
                <div class="card-statistic-4">
                    <div class="align-items-center justify-content-between">
                        <div class="row ">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                <div class="card-content">
                                    <h5 class="font-15">Gate Pass</h5>
                                    <h2 class="mb-3 font-18">
                                        @php
                                            $gatepass = \App\Models\GatePass::count();
                                            echo $gatepass;
                                        @endphp
                                    </h2>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                <div class="banner-img">
                                    <img src="{{ asset('assets/img/banner/2.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('create_gatepass') }}" class="btn btn-primary m-1"><i class="fas fa-plus"></i></a>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <div class="card">
                <div class="card-statistic-4">
                    <div class="align-items-center justify-content-between">
                        <div class="row ">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                <div class="card-content">
                                    <h5 class="font-15">Car Inventory</h5>
                                    <h2 class="mb-3 font-18">
                                        @php
                                            $Quotation = \App\Models\CarInventory::distinct()->count('job_id');
                                            echo $Quotation;
                                        @endphp
                                    </h2>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                <div class="banner-img">
                                    <img src="{{ asset('assets/img/banner/3.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('car_inventory_create') }}" class="btn btn-primary m-1"><i class="fas fa-plus"></i></a>
                </div>
            </div>
        </div>
        {{-- <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="card">
            <div class="card-statistic-4">
              <div class="align-items-center justify-content-between">
                <div class="row ">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                    <div class="card-content">
                      <h5 class="font-15">Revenue</h5>
                      <h2 class="mb-3 font-18">$48,697</h2>
                      <p class="mb-0"><span class="col-green">42%</span> Increase</p>
                    </div>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                    <div class="banner-img">
                      <img src="assets/img/banner/4.png" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> --}}
    </div>




@endsection
