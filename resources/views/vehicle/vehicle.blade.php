@extends('layouts.main')

@section('title', 'Vehicle Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Vehicle Lists</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-success" data-toggle="modal"
                                data-target=".VehicleCreateModal"><i class="fas fa-plus">&nbsp;</i> Create Vehicle
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 130px;">#</th>
                                        <th>Registration Number</th>
                                        {{-- <th>Engine Number</th> --}}
                                        <th>Customer Name</th>
                                        {{-- <th>Brand</th> --}}
                                        {{-- <th>Model</th> --}}
                                        {{-- <th>Year</th> --}}
                                        {{-- <th>Seats</th>
                                        <th>Colour</th>
                                        <th>Body Style</th>
                                        <th>Vehicle Type</th>
                                        <th>Fuel Type</th>
                                        <th>CC</th>
                                        <th>Country Origin</th> --}}
                                        {{-- <th>Chesis Number</th> --}}
                                        {{-- <th>ODO</th> --}}
                                        <th class="text-center" style="width: 150px;">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @if (!$Vehicles->isEmpty())
                                        @foreach ($Vehicles as $Vehicle)
                                            {{-- {{ dd($Vehicle) }} --}}
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $Vehicle->registration_number }}</td>
                                                {{-- <td>{{ $Vehicle->engine_number }}</td> --}}
                                                <td>{{ $Vehicle->customer->name }}</td>
                                                {{-- <td>{{ $Vehicle->brand->name }}</td> --}}
                                                {{-- <td>
                                                @foreach ($Vehicle->brand->models as $vmodel)
                                                    {{ $vmodel->name }}
                                                @endforeach
                                            </td> --}}
                                                {{-- <td>{{ $Vehicle->year }}</td>
                                            <td>{{ $Vehicle->seats }}</td>
                                            <td>{{ $Vehicle->colour }}</td>
                                            <td>{{ $Vehicle->body_style }}</td>
                                            <td>{{ $Vehicle->vehicle_type }}</td>
                                            <td>{{ $Vehicle->fuel_type }}</td>
                                            <td>{{ $Vehicle->cc }}</td>
                                            <td>{{ $Vehicle->country_origin }}</td>
                                            <td>{{ $Vehicle->chesis_number }}</td> --}}
                                                {{-- <td>{{ $Vehicle->odo }}</td> --}}
                                                {{-- <td></td> --}}
                                                <td>
                                                    <button type="button" class="btn btn-info" data-toggle="modal"
                                                        data-target="#ViewVehicleModal_{{ $Vehicle->id }}"><i
                                                            class="far fa-eye"></i>
                                                    </button>

                                                    <button type="button" class="btn btn-success" data-toggle="modal"
                                                        data-target="#EditVehicleModal_{{ $Vehicle->id }}"><i
                                                            class="far fa-edit"></i>
                                                    </button>

                                                    <a href="{{ route('vehicle_delete', ['id' => $Vehicle->id]) }}"
                                                        class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i></a>
                                                </td>
                                            </tr>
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

@include('modals.vehicle_create')
@include('modals.vehicle_brand_create')
@include('modals.vehicle_model_create')

{{-- Edit Modal --}}

@foreach ($Vehicles as $Vehicle)

    <div class="modal fade " id="EditVehicleModal_{{ $Vehicle->id }}"  role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myLargeModalLabel">Edit {{ $Vehicle->registration_number }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('vehicle_update', ['id' => $Vehicle->id]) }}" method="POST">
                        @csrf
                        @include('layouts.error')
                        <div class="form-row">
                            <div class="form-group col-md-12" style="margin-top: 10px;">
                                <label for="">Select Customer <span class="text-danger">*</span></label>
                                <select name="customer_id" class="form-control select2" required>
                                    <option value="" selected disabled>Select Customer</option>
                                    @foreach ($Customers as $Customer)
                                        <option value="{{ $Customer->id }}"
                                            {{ $Vehicle->customer->id == $Customer->id ? 'selected' : '' }}> {{ $Customer->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- <div class="form-group col-md-4">
                                <label for="" class="d-block">Select Brand</label>
                                <div class="input-group">
                                    <select name="brand_id" id="brand_id" class="form-control select2" required>
                                        <option value="" selected disabled>Select Brand</option>
                                        @foreach ($VehicleBrands as $VehicleBrand)
                                            <option value="{{ $VehicleBrand->id }}"
                                                {{ $Vehicle->brand->id == $VehicleBrand->id ? 'selected' : '' }}> {{ $VehicleBrand->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="" class="d-block">Select Model</label>
                                <div class="input-group">
                                    <select name="model_id" id="model_id" class="form-control select2" required>
                                        <option value="" selected disabled>Select Model</option>
                                    </select>
                                </div>
                            </div> --}}


                            <div class="form-group col-md-12">
                                <label for="inputPassword4">Registration Number <span class="text-danger">*</span></label>
                                <div class="row">
                                    <div class="input-group mb-3 ">
                                        <div class="input-group-prepend" style="margin-left: 16px;">
                                            <select name="metro" class="form-control" required>
                                                <option disabled selected="" value="">Metro</option>
                                                <option value="Barishal Metro" {{ $Vehicle->metro == "Barishal Metro" ? 'selected' : '' }} >Barishal Metro</option>
                                                <option value="Bandarban Metro" {{ $Vehicle->metro == "Bandarban Metro" ? 'selected' : '' }} >Bandarban Metro</option>
                                                <option value="Chotto Metro" {{ $Vehicle->metro == "Chotto Metro" ? 'selected' : '' }}  >Chotto Metro</option>
                                                <option value="Dhaka Metro" {{ $Vehicle->metro == "Dhaka Metro" ? 'selected' : '' }}>Dhaka Metro</option>
                                                <option value="Narayanganj Metro" {{ $Vehicle->metro == "Narayanganj Metro" ? 'selected' : '' }} >Narayanganj Metro</option>
                                                <option value="Mymensingh Metro" {{ $Vehicle->metro == "Mymensingh Metro" ? 'selected' : '' }} >Mymensingh Metro</option>
                                                <option value="Rajshahi Metro" {{ $Vehicle->metro == "Rajshahi Metro" ? 'selected' : '' }} >Rajshahi Metro</option>
                                                <option value="Rongpur Metro" {{ $Vehicle->metro == "Rongpur Metro" ? 'selected' : '' }} >Rongpur Metro</option>
                                                <option value="Khulna Metro" {{ $Vehicle->metro == "Khulna Metro" ? 'selected' : '' }} >Khulna Metro</option>
                                                <option value="Unregister" {{ $Vehicle->metro == "Unregister" ? 'selected' : '' }} >Unregister</option>
                                            </select>
                                        </div>
                                        <select name="serial" class="form-control" required>
                                            <option disabled="" selected="" value="">Category</option>
                                            <option value="A"  {{ $Vehicle->serial == "A" ? 'selected' : '' }}>A</option>
                                            <option value="BA"  {{ $Vehicle->serial == "BA" ? 'selected' : '' }}>BA</option>
                                            <option value="BHA"  {{ $Vehicle->serial == "BHA" ? 'selected' : '' }}>BHA</option>
                                            <option value="CA"  {{ $Vehicle->serial == "CA" ? 'selected' : '' }}>CA</option>
                                            <option value="CHA"  {{ $Vehicle->serial == "CHA" ? 'selected' : '' }}>CHA</option>
                                            <option value="DA"  {{ $Vehicle->serial == "DA" ? 'selected' : '' }}>DA</option>
                                            <option value="DHA"  {{ $Vehicle->serial == "DHA" ? 'selected' : '' }}>DHA</option>
                                            <option value="E"  {{ $Vehicle->serial == "E" ? 'selected' : '' }}>E</option>
                                            <option value="FA"  {{ $Vehicle->serial == "FA" ? 'selected' : '' }}>FA</option>
                                            <option value="GA"  {{ $Vehicle->serial == "GA" ? 'selected' : '' }}>GA</option>
                                            <option value="GHA"  {{ $Vehicle->serial == "GHA" ? 'selected' : '' }}>GHA</option>
                                            <option value="HA"  {{ $Vehicle->serial == "HA" ? 'selected' : '' }}>HA</option>
                                            <option value="JA"  {{ $Vehicle->serial == "JA" ? 'selected' : '' }}>JA</option>
                                            <option value="JHA"  {{ $Vehicle->serial == "JHA" ? 'selected' : '' }}>JHA</option>
                                            <option value="KA"  {{ $Vehicle->serial == "KA" ? 'selected' : '' }}>KA</option>
                                            <option value="KHA"  {{ $Vehicle->serial == "KHA" ? 'selected' : '' }}>KHA</option>
                                            <option value="LA"  {{ $Vehicle->serial == "LA" ? 'selected' : '' }}>LA</option>
                                            <option value="NA"  {{ $Vehicle->serial == "NA" ? 'selected' : '' }}>NA</option>
                                            <option value="PA"  {{ $Vehicle->serial == "PA" ? 'selected' : '' }}>PA</option>
                                            <option value="SA"  {{ $Vehicle->serial == "SA" ? 'selected' : '' }}>SA</option>
                                            <option value="SHA"  {{ $Vehicle->serial == "SHA" ? 'selected' : '' }}>SHA</option>
                                            <option value="TA"  {{ $Vehicle->serial == "TA" ? 'selected' : '' }}>TA</option>
                                            <option value="THA"  {{ $Vehicle->serial == "THA" ? 'selected' : '' }}>THA</option>
                                            <option value="U"  {{ $Vehicle->serial == "U" ? 'selected' : '' }}>U</option>
                                            <option value="Unregister"  {{ $Vehicle->serial == "Unregister" ? 'selected' : '' }}>Unregister</option>
                                        </select>
                                        <div class="input-group-append" style="margin-right: 20px;">
                                            <input class="form-control" name="number_plate" type="text" value=" {{ $Vehicle->number_plate  }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputEmail4">Year</label>
                                <input name="year" type="text" class="form-control" placeholder="Year"
                                    value="{{ $Vehicle->year }}">
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputPassword4">Seats Number</label>
                                <input name="seats" type="text" class="form-control" placeholder="Seats Number"
                                    value="{{ $Vehicle->seats }}">
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputPassword4">Colour</label>
                                <input name="colour" type="text" class="form-control" placeholder="Colour"
                                    value="{{ $Vehicle->colour }}">
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputEmail4">Body Style </label>
                                <input name="body_style" type="text" class="form-control" placeholder="Body Style"
                                    value="{{ $Vehicle->body_style }}">
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputPassword4">Vehicle Type</label>
                                <input name="vehicle_type" type="text" class="form-control" placeholder="Vehicle Type"
                                    value="{{ $Vehicle->vehicle_type }}">
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputPassword4">Fuel Type</label>
                                <input name="fuel_type" type="text" class="form-control" placeholder="Fuel Type"
                                    value="{{ $Vehicle->fuel_type }}">
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputEmail4">CC </label>
                                <input name="cc" type="text" class="form-control" placeholder="CC"
                                    value="{{ $Vehicle->cc }}">
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputPassword4">Country Origin</label>
                                <input name="country_origin" type="text" class="form-control"
                                    placeholder="Country Origin" value="{{ $Vehicle->country_origin }}">
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputEmail4">Chesis Number </label>
                                <input name="chesis_number" type="text" class="form-control"
                                    placeholder="Chesis Number" value="{{ $Vehicle->chesis_number }}">
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputPassword4">Engine Number</label>
                                <input name="engine_number" type="text" class="form-control"
                                    placeholder="Engine Number" value="{{ $Vehicle->engine_number }}">
                            </div>

                        </div>
                        <button type="submit" value="submit" class="btn btn-primary">
                            <i class="fas fa-save">&nbsp;</i> Update Vehicle
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach


{{-- view --}}
@foreach ($Vehicles as $Vehicle)

    <div class="modal fade " id="ViewVehicleModal_{{ $Vehicle->id }}" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myLargeModalLabel">Registration Number: {{ isset($Vehicle->registration_number) ? $Vehicle->registration_number : ''  }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="">
                                <tbody style="margin: 0 auto !important;">

                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Customer Name :</td>
                                        <td class="border border-secondary p-2">{{ isset($Vehicle->customer->name) ? $Vehicle->customer->name : ''  }}</td>
                                    </tr>

                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Registration Number :</td>
                                        <td class="border border-secondary p-2">{{ isset($Vehicle->registration_number) ? $Vehicle->registration_number : ''  }}</td>
                                    </tr>

                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Engine Number :</td>
                                        <td class="border border-secondary p-2">{{ isset($Vehicle->engine_number) ? $Vehicle->engine_number : '' }}</td>
                                    </tr>

                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Chesis Number :</td>
                                        <td class="border border-secondary p-2">{{ isset($Vehicle->chesis_number) ? $Vehicle->chesis_number : '' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Brand :</td>
                                        <td class="border border-secondary p-2">{{ isset($Vehicle->brand->name) ? $Vehicle->brand->name : '' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Model :</td>
                                        <td class="border border-secondary p-2">
                                        @foreach ($Vehicle->brand->models as $vmodel)
                                            {{ isset($vmodel->name) ? $vmodel->name : '' }}
                                        @endforeach
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Year :</td>
                                        <td class="border border-secondary p-2">{{ isset($Vehicle->year) ? $Vehicle->year : '' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Seats :</td>
                                        <td class="border border-secondary p-2">{{ isset($Vehicle->seats) ? $Vehicle->seats : '' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Colour :</td>
                                        <td class="border border-secondary p-2">{{ isset($Vehicle->colour) ? $Vehicle->colour : '' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Body Style :</td>
                                        <td class="border border-secondary p-2">{{ isset($Vehicle->body_style) ? $Vehicle->body_style : '' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Vehicle Type :</td>
                                        <td class="border border-secondary p-2">{{ isset($Vehicle->vehicle_type) ? $Vehicle->vehicle_type : '' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Fuel Type :</td>
                                        <td class="border border-secondary p-2"> {{ isset($Vehicle->fuel_type) ? $Vehicle->fuel_type : '' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-dark border border-secondary p-2">CC :</td>
                                        <td class="border border-secondary p-2">{{ isset($Vehicle->cc) ? $Vehicle->cc : '' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-dark border border-secondary p-2">Country Origin :</td>
                                        <td class="border border-secondary p-2">{{ isset($Vehicle->country_origin) ? $Vehicle->country_origin : '' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

@section('js')
    <script>
        (function() {

            $('body').on('change', '#brand_id', function() {
                $("#edt_model_id").val(null).trigger('change');
                let add_brand_model = [];
                let brand_id = $(this).val();
                let url = '{{ route('brand_model', ':brand_id') }}';

                url = url.replace(':brand_id', brand_id);

                $.ajax({
                    url: url,
                    method: "get",
                    success: function(res) {
                        $("#edt_model_id").empty();
                        $("#edt_model_id").select2();


                        res.data.forEach((model) => {
                            add_brand_model.push({
                                id: model.id,
                                text: `${model.name}`
                            });
                        });

                        $("#edt_model_id").select2({
                            data: add_brand_model
                        });

                    }
                })
                console.log(add_brand_model)

            })
            //Brand Wise Model in Vehicle Create
            $('body').on('change', '#brand_id', function() {
                $("#model_id").val(null).trigger('change');
                let add_brand_model = [];
                let brand_id = $(this).val();
                let url = '{{ route('brand_model', ':brand_id') }}';

                url = url.replace(':brand_id', brand_id);

                $.ajax({
                    url: url,
                    method: "get",
                    success: function(res) {
                        $("#model_id").empty();
                        $("#model_id").select2();


                        res.data.forEach((model) => {
                            add_brand_model.push({
                                id: model.id,
                                text: `${model.name}`
                            });
                        });

                        $("#model_id").select2({
                            data: add_brand_model
                        });

                    }
                })
                console.log(add_brand_model)

            })




            // $('body').on('change', '#customer_id', function() {
            //     $("#vehicle_id").val(null).trigger('change');
            //     let add_customer_vehicle = [];
            //     let customer_id = $(this).val();
            //     let url = '{{ route('customer-vehicle', ':cust_id') }}';

            //     url = url.replace(':cust_id', customer_id);

            //     $.ajax({
            //         url: url,
            //         method: "get",
            //         success: function(res) {
            //             $("#vehicle_id").empty();
            //             $("#vehicle_id").select2();


            //             res.data.forEach((vehicle) => {
            //                 add_customer_vehicle.push({
            //                     id: vehicle.id,
            //                     text: `${vehicle.registration_number} ${vehicle.brand.name} ${vehicle.engine_number} ${vehicle.chesis_number}`
            //                 });
            //             });

            //             $("#vehicle_id").select2({
            //                 data: add_customer_vehicle
            //             });

            //         }
            //     })

            //     console.log(add_customer_vehicle)

            // })
        })($)
    </script>
@endsection
