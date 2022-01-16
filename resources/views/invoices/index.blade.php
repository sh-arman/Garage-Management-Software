@extends('layouts.main')

@section('title', 'Job Card Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Invoice Lists</h4>
                        <div class="card-header-action">
                            <a class="btn btn-primary" href="{{ route('invoice_create') }}">
                                <i class="fas fa-plus">&nbsp;</i> Create Invoice
                            </a>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                {{-- <table id="table_id" class="table table-striped table-hover" style="width:100%"> --}}

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Job Card No</th>
                                        <th>Customer</th>
                                        <th>Vehicle</th>
                                        <th>Service</th>
                                        <th>Amount</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!$invoices->isEmpty())
                                        @foreach ($invoices as $invoice)
                                            {{-- @foreach ($invoice->job as $cust) --}}

                                                <tr>
                                                    <td>{{ $invoice->job->id }}</td>
                                                    <td>{{ $invoice->job->job_card_no }}</td>
                                                    <td>ID: {{ $invoice->job->customer->id }}<br>
                                                        Name: {{ $invoice->job->customer->name }}<br>
                                                        Phone: {{ $invoice->job->customer->phone }}<br>
                                                        Email: {{ $invoice->job->customer->email }}
                                                    </td>
                                                    <td>
                                                        @if ($invoice->job->vehicle->registration_number)
                                                            Registration
                                                            No:{{ $invoice->job->vehicle->registration_number }}
                                                        @endif<br>
                                                        @if ($invoice->job->vehicle->chesis_number)
                                                            Chesis No:{{ $invoice->job->vehicle->chesis_number }}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @foreach (json_decode($invoice->service_charge_id) as $service)
                                                            @php

                                                                //dd($service);
                                                                // //dd($note);
                                                                $services = \App\Models\ServiceCharge::where('id', $service->service_charge_id)->first();
                                                                //dd($notes);
                                                                // echo '<span class="badge badge-secondary" style="margin-bottom:5px;">' . $services->description . '</span>' . '<br/>';

                                                                echo '<span class="badge badge-secondary" style="margin-bottom:5px;">' . $services->description . '</span>' . '<br/>';
                                                            @endphp
                                                        @endforeach
                                                    </td>
                                                    <td>

                                                        @foreach (json_decode($invoice->service_charge_id) as $amount)
                                                            @php
                                                                echo '<span class="badge badge-secondary" style="margin-bottom:5px;">' . $amount->amount . '</span>' . '<br/>';
                                                            @endphp
                                                        @endforeach
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('invoice_print', $invoice->id) }}"
                                                            class="btn btn-primary"><i
                                                                class="fas fa-file">&nbsp;</i>Print</a>
                                                    </td>
                                                </tr>
                                            {{-- @endforeach --}}
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


