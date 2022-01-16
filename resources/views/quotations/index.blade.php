@extends('layouts.main')

@section('title', 'Job Card Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Quotation Lists</h4>
                        <div class="card-header-action">
                           <a class="btn btn-primary" href="{{ route('quotation_create') }}">
                                <i class="fas fa-plus">&nbsp;</i> Create Quotation
                            </a>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Job Card No</th>
                                        <th>Quotation No</th>
                                        <th>Customer Information</th>
                                        <th>Vehicle Information</th>
                                        <th>In Time</th>
                                        {{-- <th>Out Time</th> --}}
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- @php dd($data); @endphp --}}

                                    @foreach ($data as $key => $d)
                                    {{-- @php dd($d); @endphp --}}
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            {{ isset($d->job->job_card_no) ? $d->job->job_card_no : 0}}
                                        </td>
                                        <td>{{ $d->id }}</td>
                                        <td>
                                            <b>Name:</b> {{ isset($d->job->customer->name) ? $d->job->customer->name : 0}} <br>
                                            <b>phone:</b> {{ isset($d->job->customer->phone) ? $d->job->customer->phone : 0}} <br>
                                            <b>Email:</b> {{ isset($d->job->customer->email) ? $d->job->customer->email : 0}} <br>
                                        </td>
                                        <td>
                                            <b>Registration No:</b>{{ isset($d->job->vehicle->registration_number) ? $d->job->vehicle->registration_number : 0}}<br>
                                            <b>Chesis No:</b>{{ isset($d->job->vehicle->chesis_number) ? $d->job->vehicle->chesis_number : 0}}<br>
                                        </td>
                                        <td>{{ isset($d->job->intime) ? $d->job->intime : 0}} </td>
                                        {{-- <td>{{ $job->outtime }}</td> --}}
                                        <td>
                                            <a href="{{ route('quotation_edit',['id'=> $d->id]) }}" class="btn btn-info m-1"><i class="fas fa-edit">&nbsp;</i>Edit</a>
                                            <a href="{{ route('quotation_print',['id'=> $d->id]) }}" class="btn btn-primary m-1"><i class="fas fa-file">&nbsp;</i>Quotation</a>
                                            <a href="{{ route('customer_invoice',$d->id) }}" class="btn btn-primary m-1"><i class="fas fa-file">&nbsp;</i>Customer Invoice</a>
                                            <a href="{{ route('office_invoice',$d->id) }}" class="btn btn-primary m-1"><i class="fas fa-file">&nbsp;</i>Offiee Invoice</a>
                                            <a href="{{ route('both_invoice',$d->id) }}" class="btn btn-primary m-1"><i class="fas fa-file">&nbsp;</i>Both Invoice</a>

                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

