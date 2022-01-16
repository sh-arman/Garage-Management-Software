@extends('layouts.main')

@section('title', 'Quotation Edit | Top Gear Auto Service BD Ltd')

@section('content')
<style>
    .select2-container {
        width: 100%!important;
    }
</style>

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">

                    <div class="card-body">
                        <h4>Edit Quotation - Job Card No: {{ $datas->job->job_card_no }} </h4>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="">
                    <form class="" action="{{ route('quotation_update',$datas->id ) }}" method="post">
                        @csrf
                        <div class="card">

                            <div class="card-header">
                                <h4>1. Job Card <span class="text-danger">*</span></h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    {{-- {{ dd($datas->job); }} --}}
                                    <input type="hidden" name="job_id" value="{{ $datas->job->id }}">
                                    <select class="form-control select2" disabled>
                                        @foreach ($jobs as $job)
                                            <option class="form-control" value="{{ $job->id }}" {{$datas->job->id == $job->id ? 'selected' : ''}}>
                                                <b>Customer Name:&nbsp;&nbsp;{{ $job->customer->name }}</b>&nbsp;&nbsp;|
                                                <b>Job Card No:</b> &nbsp;{{ $job->job_card_no }}&nbsp;|
                                                <b>Registration Number:</b> &nbsp;  {{ $job->vehicle->registration_number }}&nbsp;|
                                                <b>Brand:</b> &nbsp;{{ $job->vehicle->brand->name }}
                                                <b>-Model:</b> &nbsp;{{ $job->vehicle->model->name }}
                                                <b>-Year:</b> &nbsp;{{ $job->vehicle->year }}
                                            </option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>

                           {{-- spare parts --}}
                           <div class="card-header">
                            <h4>2. Spare Part's <span class="text-danger">*</span></h4>
                            {{-- <div class="card-header-action">
                                <button type="button" class="btn btn-info" data-toggle="modal"
                                    data-target=".SparePartsModal">
                                    <i class="fas fa-plus">&nbsp;</i> Create
                                </button>
                                <button type="button" class="btn btn-primary addRow">
                                    <i class="fas fa-plus">&nbsp;</i>Add
                                </button>
                            </div> --}}
                        </div>
                        <div class="card-body">
                            <table class="table" id="sparePartsTable">
                                <thead>
                                    <th>Sapre Parts</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Amount</th>
                                    <th>Remarks</th>
                                    <th>
                                        <button type="button" class="btn btn-primary addRow">
                                            <i class="fas fa-plus">&nbsp;</i>
                                        </button>
                                    </th>
                                </thead>
                                <tbody class="tbody_custom">
                                    @foreach ($datas->spareParts as $sparePart)
                                    <tr class="SparePartSelect" id="SparePartSelectID">
                                        <td>
                                            <select name="spare_part_id[]" class=" form-control" onchange="setAmount(this)">
                                                <option value="" selected disabled>Select Spare Part</option>
                                                {{-- @foreach ($datas->spareParts as $sp) --}}
                                                     @foreach ($spareParts as $sp)
                                                        <option value="{{ $sp->id }}" {{$sp->id == $sparePart->id ? 'selected' : ''}}>
                                                            {{ $sp->name }}
                                                        </option>
                                                    @endforeach
                                                {{-- @endforeach --}}
                                            </select>
                                        </td>

                                        <td><input name="spare_part_quantity[]" type="number" class="form-control quantity" onkeyup="calCulateTotal(this)" value="{{ $sparePart->pivot->spare_part_quantity}}"></td>
                                        <td><input name="spare_part_unitprice[]" type="number" class="form-control unitPrice" value="{{ $sparePart->pivot->spare_part_unitprice}}" id="myInput"  onkeyup="calCulateTotal(this)"> </td>
                                        <td><input name="spare_part_amount[]" type="number" class="form-control amount" value="{{ $sparePart->pivot->spare_part_amount}}"></td>
                                        <td><input name="spare_part_remarks[]" type="text" class="form-control"  value="{{ $sparePart->pivot->spare_part_remarks}}"></td>
                                        <td class="col-1">
                                            <button type="button" data-spare_part_id="{{$sparePart->id}}"  class="btn btn-danger form-control removeRow" > <i class="fas fa-trash-alt ">&nbsp;</i></button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- 3. 3rd Party Work --}}
                        <div class="card-header">
                            <h4>3. Third Party Work's</h4>
                        </div>
                        <div class="card-body">
                            {{-- @php
                                dd($datas->thirdParties);
                            @endphp --}}
                            <table class="table" id="thirdPartyTable">
                                <thead>
                                    <th>Third Party</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Amount</th>
                                    <th>Remarks</th>
                                    <th>
                                        <button type="button" class="btn btn-primary ThirdParty">
                                            <i class="fas fa-plus">&nbsp;</i>
                                        </button>
                                    </th>
                                </thead>
                                <tbody class="tbody_addThirdParty">
                                    @foreach ($datas->thirdParties as $thrdParty)
                                    <tr class="addThirdPartyTr" id="addThirdPartyTrID">
                                        <td>
                                            <select name="third_party_id[]" class=" form-control " onchange="setAmount(this)">
                                                <option value="" selected disabled>Select Third Party</option>
                                                @foreach ($thridParties as $thridParty)
                                                    <option value="{{ $thridParty->id }}" {{ $thridParty->id == $thrdParty->id ? 'selected' : '' }}>
                                                        {{ $thridParty->description }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        <td><input name="third_party_quantity[]" type="number" class="form-control quantity" onkeyup="calCulateTotal(this)" placeholder="QTY" value="{{ $thrdParty->pivot->third_party_quantity }}"></td>
                                        <td><input name="third_party_unitprice[]" type="number" class="form-control unitPrice" placeholder="Unit Price" id="myInput" onkeyup="calCulateTotal(this)" value="{{ $thrdParty->pivot->third_party_unitprice }}"></td>
                                        <td><input name="third_party_amount[]" type="number" class="form-control amount" placeholder="Amount" value="{{ $thrdParty->pivot->third_party_amount }}"></td>
                                        <td><input name="third_party_remarks[]" type="text" class="form-control" placeholder="Remarks" value="{{ $thrdParty->pivot->third_party_remarks }}"></td>

                                        <td class="col-1">
                                            <button type="button" data-third_party_id="{{$thrdParty->id}}"
                                                class="btn btn-danger form-control removeThirdParty">
                                                <i class="fas fa-trash-alt">&nbsp;</i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- 4. Service Charge --}}
                        <div class="card-header">
                            <h4>4. Service</h4>
                            {{-- <div class="card-header-action">
                                <button type="button" class="btn btn-info" data-toggle="modal"
                                    data-target=".ServiceChargeModal">
                                    <i class="fas fa-plus">&nbsp;</i> Create
                                </button>
                                <button type="button" class="btn btn-primary ServiceCharge">
                                    <i class="fas fa-plus">&nbsp;</i> Add
                                </button>
                            </div> --}}
                        </div>
                        <div class="card-body">
                            <table class="table" id="serviceChargeTable">
                                <thead>
                                    <th>Service Category</th>
                                    <th>Service</th>
                                    <th>Amount</th>
                                    <th>Remarks</th>
                                    <th>
                                        <button type="button" class="btn btn-primary ServiceCharge">
                                            <i class="fas fa-plus">&nbsp;</i>
                                        </button>
                                    </th>
                                </thead>
                                <tbody class="tbody_ServiceCharge">
                                    @foreach ($datas->serviceCharges as $serviceCharge)
                                    <tr class="addServiceChargeTr" id="addServiceChargeTrSL">
                                        <td>
                                            <select name="service_category_id[]" class="category-select2 form-control" onchange="setAmount(this)">
                                                <option value="" selected disabled>Select Service Category</option>

                                                @foreach ($serviceCategories as $serviceCategory)
                                                    <option value="{{ $serviceCategory->id }}" {{ $serviceCharge->service_category_id == $serviceCategory->id ? 'selected' : '' }}>{{ $serviceCategory->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="service_charge_id[]" class="morphable form-control" onchange="setAmount(this)">
                                                <option value="" selected disabled>Select Service</option>
                                                @foreach ($serviceCharges as $srvcCharge)
                                                    <option value="{{ $srvcCharge->id }}" {{ $srvcCharge->id == $serviceCharge->id ? 'selected' : '' }}>
                                                        {{ $srvcCharge->description }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        <td><input name="service_charge_amount[]" type="text" class="form-control unitPrice" placeholder="Amount" value="{{ $serviceCharge->pivot->service_charge_amount }}"></td>
                                        <td><input name="service_charge_remarks[]" type="text" class="form-control" placeholder="Remarks" value="{{ $serviceCharge->pivot->service_charge_remarks }}"></td>

                                        <td class="col-1">
                                            <button type="button" data-service_charge_id="{{ $serviceCharge->id }}"
                                                class="btn btn-danger form-control removeServiceCharge">
                                                <i class="fas fa-trash-alt">&nbsp;</i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Quotation Notes --}}
                        <div class="card-header">
                            <h4>Notes</h4>
                            <div class="card-header-action">
                                <button type="button" class="btn btn-primary form-control addNote">
                                    <i class="fas fa-plus">&nbsp;</i>Add
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table" id="notesTable">
                                <tbody class="tbody_note">
                                    @foreach (json_decode($datas->note_id) as $id)
                                    <tr class="" id="addNote">
                                        <td>
                                            <select name="note_id[]" class=" form-control ">
                                                @foreach ($notes as $note)
                                                    <option value="{{ $note->id }}" {{ $id->note_id == $note->id ? 'selected' : '' }}>{{ $note->note }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="col-1">
                                            <button type="button" class="btn btn-danger form-control removeNote" >
                                                <i class="fas fa-trash-alt">&nbsp;</i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Discount --}}
                        <div class="card-header">
                            <h4>Discount</h4>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td><input name="quotation_discount" type="number" class="form-control" placeholder="Discount In BDT" value="{{ $datas->quotation_discount }}"></td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save">&nbsp;</i>Update</button>
                            </div>
                        </div>


                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@include('modals.spare_part_create')
@include('modals.third_party_create')
@include('modals.service_charge_create')


@section('js')
    <script>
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
                $(this).parent().siblings().find('select').each(function(index, element) {
                    // populateSelect(element, route('categories.show', selectedValue), true, true);
                    populateSelect(element, '/service-category/' + selectedValue, true, true);
                });
            });
        }

        $(document).ready(function() {
            // invokes select2 for all selects
            $(document).find('select').select2().each(function(index, element) {
                $(element).select2();
            });

            // populateSelect('.category-select2', route('categories.index'));
            // populateSelect('.category-select2', '/service-category');
            registerListeners();


        });



        //Spare Parts
        $('.addRow').on('click', function() {
            addRow();
        });
        let delete_spare_part_id = '';

        $('tbody').on('click', '.removeRow', function() {
            $(this).parent().parent().remove();
            delete_spare_part_id =$(this).data('spare_part_id');
        });

        function addRow() {
            // destroying all select2 instances on the origin div
            $("#sparePartsTable").find('select').select2().each(function(index, element) {
                $(element).select2('destroy');
            });
            let theCopy = $('#SparePartSelectID').clone().removeAttr('id');
            theCopy.find('button').removeAttr('disabled');
            theCopy.appendTo('.tbody_custom');
            // reinitiating select for all selects in the complains div
            $('#sparePartsTable').find('select').select2().each(function(index, element) {
                $(element).select2();
            });
        }
        //Parts Wise Qty
        function setAmount(element) {
            var partDetails = $(element).val();
            var explodeDetails = partDetails.split("_");
            var price = explodeDetails[1];
            $(element).parent().parent('tr').find('.unitPrice').val(price);
            console.log(price);
        }

        function calCulateTotal(element) {
            var price = $(element).parent().parent('tr').find('.unitPrice').val();
            var quantity = $(element).parent().parent('tr').find('.quantity').val();
            var total = price * quantity;

            $(element).parent().parent('tr').find('.amount').val(total);
            console.log(total);
        }

        //3rd Party Works
        $('.ThirdParty').on('click', function() {
            ThirdParty();
        });
        let delete_third_party_id = '';

        $('tbody').on('click', '.removeThirdParty', function() {
            $(this).parent().parent().remove();
            delete_third_party_id = $(this).data('third_party_id');
        });

        function ThirdParty() {
            // destroying all select2 instances on the origin div
            $("#thirdPartyTable").find('select').select2().each(function(index, element) {
                $(element).select2('destroy');
            });

            // thirdPartyTable
            let theCopy = $('#addThirdPartyTrID').clone().removeAttr('id');
            theCopy.find('button').removeAttr('disabled');
            theCopy.appendTo('.tbody_addThirdParty');

            // reinitiating select for all selects in the complains div
            $('#thirdPartyTable').find('select').select2().each(function(index, element) {
                $(element).select2();
            });
        };


        //Service Charge
        $('.ServiceCharge').on('click', function() {
            ServiceCharge();
        });
        // Remove
        let delete_service_id = '';
        $('tbody').on('click', '.removeServiceCharge', function() {
            $(this).parent().parent().remove();
            delete_service_id = $(this).data('service_charge_id');
        });



        function ServiceCharge() {
            $('.category-select2').off('change');

            $("#serviceChargeTable").find('select').select2().each(function(index, element) {
                $(element).select2('destroy');
            });

            let theCopy = $('#addServiceChargeTrSL').clone().removeAttr('id');
            theCopy.find('input').each(function() {
                $(this).val('');
            })
            theCopy.find('button').removeAttr('disabled');
            theCopy.find('select').each(function() {
                    $(this).parent().siblings().find('select').each(function(index, element) {
                        if ($(element).hasClass('morphable')) {
                            $(element)
                            .find('option')
                            .remove()
                            .end()
                            .append('<option value="" selected disabled>Select Service</option>')
                        }
                    });
                });
            theCopy.find('input').each(function() {
                    $(this).val('');
                });
            theCopy.appendTo('.tbody_ServiceCharge');

            // reinitiating select for all selects in the complains div
            $('#serviceChargeTable').find('select').select2().each(function(index, element) {
                $(element).select2();
            });

            registerListeners();
        };


        //Notes
        $('.addNote').on('click', function() {
            note();
        });
        // Remove
        $('tbody').on('click', '.removeNote', function() {
            $(this).parent().parent().remove();
        });

        function note() {
            $("#notesTable").find('select').select2().each(function(index, element) {
                $(element).select2('destroy');
            });

            let theCopy = $('#addNote').clone().removeAttr('id');
            theCopy.find('button').removeAttr('disabled');
            theCopy.appendTo('.tbody_note');

            // reinitiating select for all selects in the complains div
            $('#notesTable').find('select').select2().each(function(index, element) {
                $(element).select2();
            });
        };
    </script>
@endsection
