@extends('layouts.main')
@section('title', 'Job Card Lists | Top Gear Auto Service BD Ltd')
@section('content')
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="">
                    <form class="" action="{{ route('job_store') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="col-12">
                                <div class="card card-primary rounded-0 shadow-sm">
                                    <div class="row" style="margin-bottom: 20px; margin-top: 10;">
                                        <div class="col-md-4">
                                            <div class="card-body text-center">
                                                <h5 class="mb-0">Add Job Card </h5>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div>
                                                <label for="" class="d-block">Select Referrer </label>
                                                <select name="referrer_id" id="user_id" class="form-control">
                                                    <option value="" selected disabled></option>
                                                    @foreach ($referrers as $referrer)
                                                        <option value="{{ $referrer->id }}">{{ $referrer->name }} / {{ $referrer->phone }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="card-body text-center">
                                                <h5>
                                                    <span style="float:right">Job CardNo:&nbsp;&nbsp;{{ $job_card_no }}</span>
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="col-4">
                                <div class="card card-primary rounded-0 shadow-sm">
                                                                      <div>
                                        <label for="" class="d-block">Select Referrer </label>

                                        <select name="user_id" id="user_id" class="form-control">
                                            <option value="" selected disabled>Select Referrer</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div> --}}


                            {{-- <div class="col-4">
                                <div class="card card-primary rounded-0 shadow-sm">
                                    <div class="card-body text-center">
                                         <h5> <span style="float:right">Job Card
                                                No:&nbsp;&nbsp;{{ $job_card_no }}</span></>
                                    </div>
                                          </div>
                            </div> --}}
                            <div class="col-md-4">
                                <div class="card shadow-sm">
                                    <div class="card-header">
                                        <h4>Add Customer</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="" class="d-block">Select Customer <span class="text-danger">*</span><span
                                                    class="badge badge-primary cursor-pointer" data-toggle="modal"
                                                    data-target=".customerModal">+</span></label>
                                            <div class="input-group mb-3">
                                                <select name="customer_id" id="customer_id" class="form-control @error('customer_id') is-invalid @enderror">
                                                    <option value="" selected disabled>Select Customer</option>
                                                    @foreach ($Customers as $customer)
                                                        <option value="{{ $customer->id }}">{{ $customer->id }} -
                                                            @if ($customer->gender == 0)  Mr.  @else Mrs. @endif {{ $customer->name }}
                                                            ({{ $customer->phone }})</option>
                                                    @endforeach
                                                </select>

                                                @error('customer_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="card shadow-sm">
                                    <div class="card-header">
                                        <h4>Add Vehicle</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="" class="d-block">Select Vehicle <span class="text-danger">*</span><span
                                                            class="badge badge-primary cursor-pointer" data-toggle="modal"
                                                            data-target=".VehicleCreateModal">+</span></label>
                                                    <div class="input-group mb-3">
                                                        <select name="vehicle_id" id="vehicle_id" class="form-control @error('vehicle_id') is-invalid @enderror" >
                                                            <option value="" selected disabled>Select Vehicle</option>

                                                        </select>

                                                        @error('vehicle_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">In Time</label>
                                                    <input name="intime" value="{{ date('Y-m-d h:i:s') }}" type="text"
                                                        class="form-control " readonly />
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="Odo">ODO Meter <span class="text-danger">*</span></label>
                                                    <input name="odo" type="number" class="form-control @error('odo') is-invalid @enderror" placeholder="ODO">

                                                    @error('odo')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- {{-- Job Nature --}} -->
                        <div class="card shadow-sm">
                            <div class="card-header">
                                <h4>Job Nature</h4>
                            </div>
                            <div class="card-body">
                                {{-- <label for="job_nature">Select Job Nature</label> --}}
                                <div class="selectgroup selectgroup-pills">
                                    @foreach ($jobNatures as $jobNature)
                                        <label class="selectgroup-item">
                                            <input type="checkbox" name="job_nature_id[]" value="{{ $jobNature->id }}"
                                                class="selectgroup-input" id="job_nature">
                                            <span class="selectgroup-button">{{ $jobNature->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm" id="complains">
                            <div class="card-header">
                                <h4>Customer Complain / Work Description</h4>

                            <div class="card-header-action">
                                <button type="button" class="btn btn-primary adddiv">
                                    <i class="fas fa-plus">&nbsp;</i> Add
                                </button>
                            </div>
                        </div>
                            <div class="card-body">
                                <div class="append_div">
                                    <div class="form-row origin">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Category <span class="text-danger">*</span></label>
                                                <select name="category_id[]" class="form-control category-select2" required>
                                                    <option selected disabled value="">Select Category</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Sub Category</label>
                                                <select name="subCategory_id[]" class="form-control morphable" required>
                                                    <option selected disabled value="">Select Sub Category</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Remarks</label>
                                                <div class="input-group">
                                                    <input type="text" name="remark[]" class="form-control"
                                                        placeholder="Customer Complain / Work Description">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-md btn-danger adddiv" disabled><i class="fas fa-trash">&nbsp;</i></button>
                                                    </div>

                                                    {{-- <td class="col-1">
                                                        <button type="button"
                                                            class="btn btn-danger form-control removediv" disabled>
                                                            <i class="fas fa-trash-alt">&nbsp;</i>
                                                        </button>
                                                    </td> --}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- {{-- Notes --}} -->
                        <div class="card">
                            <div class="card-header">
                                <h4>Notes</h4>
                                <div class="card-header-action">
                                    <button type="button" class="btn btn-primary ServiceCharge">
                                        <i class="fas fa-plus">&nbsp;</i> Add
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table" id="notesTable">
                                    <tbody class="tbody_ServiceCharge">
                                        <tr class="addServiceChargeTr" id="addServiceChargeTrSL">
                                            <td>
                                                <select name="note_id[]" class="form-control" required>
                                                    <option value="" selected disabled >Select Note</option>
                                                    @foreach ($notes as $note)
                                                        <option value="{{ $note->id }}">{{ $note->note }}</option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            <td class="col-1">
                                                <button type="button"
                                                    class="btn btn-danger form-control removeServiceCharge" disabled>
                                                    <i class="fas fa-trash-alt">&nbsp;</i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>



                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary"><i
                                    class="fas fa-save">&nbsp;</i>Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        #contents div.select2-container {
            margin: 10px;
            display: block;
            max-width: 60%;
        }

    </style>
@endsection
@include('modals.customer_create')
{{-- create Vehicle --}}
@include('modals.vehicle_create')
@include('modals.vehicle_brand_create')
@include('modals.vehicle_model_create')



@section('js')
    <script>
        //Service Charge
        $('.ServiceCharge').on('click', function() {
            ServiceCharge();
        });
        // Remove
        $('tbody').on('click', '.removeServiceCharge', function() {
            $(this).parent().parent().remove();
        });

        function ServiceCharge() {
            // destroying all select2 instances on the origin div
            $("#notesTable").find('select').select2().each(function(index, element) {
                $(element).select2('destroy');
            });
            let theCopy = $('#addServiceChargeTrSL').clone().removeAttr('id')
            theCopy.find('button').removeAttr('disabled');
            theCopy.appendTo('.tbody_ServiceCharge');
            // reinitiating select for all selects in the complains div
            $('#notesTable').find('select').select2().each(function(index, element) {
                $(element).select2();
            });
        };
        // End Service Charge

        //Brand Wise Model

        (function() {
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



            $('body').on('change', '#customer_id', function() {
                $("#vehicle_id").val(null).trigger('change');
                let add_customer_vehicle = [];
                let customer_id = $(this).val();
                let url = '{{ route('customer-vehicle', ':cust_id') }}';

                url = url.replace(':cust_id', customer_id);

                $.ajax({
                    url: url,
                    method: "get",
                    success: function(res) {
                        $("#vehicle_id").empty();
                        $("#vehicle_id").select2();


                        res.data.forEach((vehicle) => {
                            add_customer_vehicle.push({
                                id: vehicle.id,
                                text: `${vehicle.registration_number} ${vehicle.brand.name} ${vehicle.engine_number} ${vehicle.chesis_number}`
                            });
                        });

                        $("#vehicle_id").select2({
                            data: add_customer_vehicle
                        });

                    }
                })

                console.log(add_customer_vehicle)

            })
        })($)


        // populates the selects with data from the server
        function populateSelect(selector, url, clean = false, enable = true) {
            const select = $(selector)

            // enable the select element if disabled
            if (enable) {
                select.prop('disabled', false);
            }

            // clean all options if clean flag is true
            if (clean) {
                select.find('option').remove().end();
            }

            // fetch data from the server
            fetch(url, {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    },
                })
                .then(res => {
                    if (!res.ok) {
                        throw Error(response.statusText);
                    }

                    return res;
                })
                .then(res => res.json())
                .then(json => {
                    json.forEach(item => {
                        select.append(new Option(item.name, item.id));
                    });
                });
        }

        function registerListeners() {
            $('.category-select2').on('change', function() {
                const selectedValue = this.value;
                $(this).parent().parent().siblings().find('select').each(function(index, element) {
                    // populateSelect(element, route('categories.show', selectedValue), true, true);
                    populateSelect(element, 'complain-categories/' + selectedValue, true, true);
                });
            });
        }

        $(document).ready(function() {
            // invokes select2 for all selects
            $(document).find('select').select2().each(function(index, element) {
                $(element).select2();
            });

            // initiating clone functionality
            $(".adddiv").click(function() {
                // disabling the event listener
                $('.category-select2').off('change');

                // destroying all select2 instances on the origin div
                $(".origin").find('select').select2().each(function(index, element) {
                    $(element).select2('destroy');
                });

                // cloning the div
                const theCopy = $(".origin").clone().removeClass('origin');
                theCopy.find(".adddiv").replaceWith(
                    '<button type="button" class="btn btn-md btn-danger removediv"><i class="fas fa-trash">&nbsp;</i></button>'
                )
                theCopy.find(".removediv").click(function() {
                    $(this).parent().parent().parent().parent().parent().remove();
                })

                theCopy.find('select').each(function() {
                    $(this).parent().parent().siblings().find('select').each(function(index, element) {
                        if ($(element).hasClass('morphable')) {
                            $(element)
                            .find('option')
                            .remove()
                            .end()
                            .append('<option value="" selected disabled>Select Sub Category</option>')
                        }
                    });
                });

                theCopy.find('input').val('');

                theCopy.prependTo(".append_div");
                // theCopy.appendTo(".append_div");

                // reinitiating select for all selects in the complains div
                $('#complains').find('select').select2().each(function(index, element) {
                    $(element).select2();
                });

                registerListeners();
            });

            // populateSelect('.category-select2', route('categories.index'));
            populateSelect('.category-select2', '/complain-categories');
            registerListeners();
        });
    </script>

@endsection
