@extends('layouts.main')
@section('title', 'Vehicle Brand Lists | Top Gear Auto Service BD Ltd')
@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Car Inventory Lists</h4>
                        <div class="card-header-action">
                            <a href="{{ route('car_inventory_create') }}" class="btn btn-success"><i class="fas fa-plus">&nbsp;</i> Create</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                {{-- <table class="table table-striped table-hover" id="table_id" style="width:100%;"> --}}

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Job Card No</th>
                                        <th>Customer</th>
                                        <th>Vehicle</th>
                                        <th>list</th>
                                        <th class="col-2">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($jobs as $data)

                                  <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $data->job_card_no }}</td>
                                    <td>{{ $data->customer->id }} | {{ $data->customer->name }} | {{ $data->customer->phone }}</td>
                                    <td>Reg No: {{ $data->vehicle->registration_number}} |Engine No: {{ $data->vehicle->engine_number }} |Chesis No: {{ $data->vehicle->chesis_number }}</td>

                                    <td>
                                        @foreach($data->carInventories as $carinventory)
                                           @foreach($carinventory->carparts as $carpart)
                                                {{-- echo $carpart->car_part_name. "<strong>"."(". $carinventory->qty.")"."</strong>"."<br/>"; --}}
                                                <strong>   {{ $carpart->car_part_name }} ( {{ $carinventory->qty }} )</strong>

                                            @endforeach
                                            @endforeach

                                           </td>

                                           <td>
                                            <a href="{{ route('car_inventory_edit',$data->id) }}" class="btn btn-primary"><i class="fas fa-edit">&nbsp;</i>EDit</a>
                                            <a href="{{ route('car_inventory_print',$data->id) }}" class="btn btn-primary"><i class="fas fa-file">&nbsp;</i>Print</a>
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

