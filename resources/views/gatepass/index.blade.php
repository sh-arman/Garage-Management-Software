@extends('layouts.main')

@section('title', 'Gate Pass Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Gate Pass Lists</h4>
                        <div class="card-header-action">
                           <a class="btn btn-primary" href="{{ route('create_gatepass') }}">
                                <i class="fas fa-plus">&nbsp;</i> Create Gate Pass
                            </a>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tableExport" cclass="table table-striped table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Gate Pass No</th>
                                        <th>Job Card No</th>
                                        <th>Customer</th>
                                        <th>Vehicle</th>
                                        <th>Payment</th>
                                        <th>Out Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($gatepasses as $gatepass)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $gatepass->id }}</td>
                                        <td>{{ $gatepass->job->job_card_no }}</td>
                                        <td>
                                            Name: {{ $gatepass->job->customer->name }}<br>
                                            Phone: {{ $gatepass->job->customer->phone }}<br>
                                            Email: {{ $gatepass->job->customer->email }}
                                        </td>
                                        <td>
                                        Registration No:  {{ $gatepass->job->vehicle->registration_number }}<br>
                                        Chesis No:  {{ $gatepass->job->vehicle->chesis_number}}<br>
                                        </td>
                                        <td>
                                            <span class="badge badge-secondary" style="margin-bottom:5px;">
                                            @if ($gatepass->payment == 'paid')
                                                PAID
                                            @elseif ($gatepass->payment == 'unpaid')
                                                UNPAID
                                            @elseif ($gatepass->payment == 'due')
                                                PARTIALLY PAID
                                            @elseif ($gatepass->payment == 'notworked')
                                                NOT WORKED
                                            @endif
                                             </span>
                                        </td>

                                        <td>{{ $gatepass->outtime }}</td>
                                        <td>
                                            {{-- <a href="{{ route('gatepass_print',$gatepass) }}" class="btn btn-primary"><i class="fas fa-file">&nbsp;</i>Print </a> --}}
                                            <a href="{{ route('gatepass_pos_print',$gatepass) }}" class="btn btn-primary"><i class="fas fa-file">&nbsp;</i>POS Print </a>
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


