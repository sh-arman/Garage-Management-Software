@extends('layouts.main')

@section('title', 'Quotation Create | Top Gear Auto Service BD Ltd')

@section('content')
    <style>
        .select2-container {
            width: 100% !important;
        }
    </style>

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-body">
                        <h4>Add Quotation</h4>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="">
                    <form class="" action="{{ route('quotation_store') }}" method="post">
                        @csrf
                        <div class="card">

                            <div class="card-header">
                                <h4>1. Job Card <span class="text-danger">*</span></h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <select name="job_id" class="form-control select2">
                                        <option value="" selected disabled>Select Job Card</option>
                                        @foreach ($jobs as $job)
                                            <option class="form-control" value="{{ $job->id }}">
                                                <b>Customer Name:&nbsp;&nbsp;{{ $job->customer->name }}</b>&nbsp;&nbsp;|
                                                <b>Job Card No:</b> &nbsp;{{ $job->job_card_no }}&nbsp;|
                                                <b>Registration Number:</b>&nbsp;{{ $job->vehicle->registration_number }}&nbsp;|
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
                                <div class="card-header-action">
                                    <button type="button" class="btn btn-info" data-toggle="modal"
                                        data-target=".SparePartsModal">
                                        <i class="fas fa-plus">&nbsp;</i> Create
                                    </button>
                                    <button type="button" class="btn btn-primary addRow">
                                        <i class="fas fa-plus">&nbsp;</i>Add
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table" id="sparePartsTable">
                                    <tbody class="tbody_custom">
                                        <tr class="SparePartSelect" id="SparePartSelectID">
                                            <td>
                                                <select name="spare_part_id[]" class=" form-control" onchange="setAmount(this)">
                                                    <option value="" selected disabled>Select Spare Part</option>
                                                    @foreach ($spareParts as $sparePart)
                                                        <option value="{{ $sparePart->id }}_{{ $sparePart->price }}">
                                                            {{ $sparePart->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            <td><input name="spare_part_quantity[]" type="number" class="form-control quantity" onkeyup="calCulateTotal(this)" placeholder="QTY"></td>
                                            {{-- <td><input name="spare_part_unitprice[]" type="text" class="form-control unitPrice" placeholder="Unite Price"></td> --}}
                                            <td><input name="spare_part_unitprice[]" type="number" class="form-control unitPrice" placeholder="Unite Price" id="myInput"  onkeyup="calCulateTotal(this)"> </td>
                                            <td><input name="spare_part_amount[]" type="number" class="form-control amount" placeholder="Amount"></td>
                                            <td><input name="spare_part_remarks[]" type="text" class="form-control"  placeholder="Remarks"></td>
                                            <td class="col-1">
                                                <button type="button" class="btn btn-danger form-control removeServiceCharge" disabled> <i class="fas fa-trash-alt ">&nbsp;</i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- 3. 3rd Party Work --}}
                            <div class="card-header">
                                <h4>3. Third Party Work's</h4>
                                <div class="card-header-action">
                                    <button type="button" class="btn btn-info" data-toggle="modal"
                                        data-target="#CreateThirdPartyModal">
                                        <i class="fas fa-plus">&nbsp;</i> Create
                                    </button>
                                    <button type="button" class="btn btn-primary ThirdParty">
                                        <i class="fas fa-plus">&nbsp;</i> Add
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table" id="thirdPartyTable">
                                    <tbody class="tbody_addThirdParty">
                                        <tr class="addThirdPartyTr" id="addThirdPartyTrID">
                                            <td>
                                                <select name="third_party_id[]" class=" form-control " onchange="setAmount(this)">
                                                    <option value="" selected disabled>Select Third Party</option>
                                                    @foreach ($thridParties as $thridParty)
                                                        <option value="{{ $thridParty->id }}_{{ $thridParty->amount }}">
                                                            {{ $thridParty->description }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td><input name="third_party_quantity[]" type="number" class="form-control quantity" onkeyup="calCulateTotal(this)" placeholder="QTY"></td>
                                            <td><input name="third_party_unitprice[]" type="number" class="form-control unitPrice" placeholder="Unite Price" id="myInput"  onkeyup="calCulateTotal(this)"></td>
                                            <td><input name="third_party_amount[]" type="number" class="form-control amount" placeholder="Amount"></td>
                                            <td><input name="third_party_remarks[]" type="text" class="form-control" placeholder="Remarks"></td>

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

                            {{-- 4. Service Charge --}}
                            <div class="card-header">
                                <h4>4. Service</h4>
                                <div class="card-header-action">
                                    <button type="button" class="btn btn-info" data-toggle="modal"
                                        data-target=".ServiceChargeModal">
                                        <i class="fas fa-plus">&nbsp;</i> Create
                                    </button>
                                    <button type="button" class="btn btn-primary ServiceCharge">
                                        <i class="fas fa-plus">&nbsp;</i> Add
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table" id="serviceChargeTable">
                                    <tbody class="tbody_ServiceCharge">
                                        <tr class="addServiceChargeTr" id="addServiceChargeTrSL">
                                            <td>
                                                <select name="service_category_id[]" class="category-select2 form-control" onchange="setAmount(this)">
                                                    <option value="" selected disabled>Select Service Category</option>

                                                    {{-- @foreach ($serviceCategories as $serviceCategory)
                                                        <option value="{{ $serviceCategory->id }}">{{ $serviceCategory->name }}</option>
                                                    @endforeach --}}
                                                </select>
                                            </td>

                                            <td>
                                                <select name="service_charge_id[]" class="morphable form-control" onchange="setAmount(this)">
                                                    <option value="" selected disabled>Select Service</option>
                                                    {{-- @foreach ($serviceCharges as $serviceCharge)
                                                        <option value="{{ $serviceCharge->id }}_{{ $serviceCharge->amount }}">
                                                            {{ $serviceCharge->description }}
                                                        </option>
                                                    @endforeach --}}
                                                </select>
                                            </td>

                                            <td><input name="service_charge_amount[]" type="text" class="form-control unitPrice" placeholder="Amount"></td>
                                            <td><input name="service_charge_remarks[]" type="text" class="form-control" placeholder="Remarks"></td>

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
                                        <tr class="" id="addNote">
                                            <td>
                                                <select name="note_id[]" class=" form-control ">
                                                    <option value="" selected disabled>Select Note</option>
                                                    @foreach ($notes as $note)
                                                        <option value="{{ $note->id }}">{{ $note->note }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="col-1">
                                                <button type="button" class="btn btn-danger form-control removeNote"
                                                    disabled>
                                                    <i class="fas fa-trash-alt">&nbsp;</i>
                                                </button>
                                            </td>
                                        </tr>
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
                                            <td><input name="quotation_discount" type="number" class="form-control" placeholder="Discount In BDT"></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save">&nbsp;</i>Save</button>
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
                    populateSelect(element, 'service-category/' + selectedValue, true, true);
                });
            });
        }

        $(document).ready(function() {
            // invokes select2 for all selects
            $(document).find('select').select2().each(function(index, element) {
                $(element).select2();
            });

            // populateSelect('.category-select2', route('categories.index'));
            populateSelect('.category-select2', '/service-category');
            registerListeners();
        });

        //Spare Parts
        $('.addRow').on('click', function() {
            addRow();
        });
        $('tbody').on('click', '.removeRow', function() {
            $(this).parent().parent().remove();
        });

        function addRow() {
            // destroying all select2 instances on the origin div
            $("#sparePartsTable").find('select').select2().each(function(index, element) {
                $(element).select2('destroy');
            });
            let theCopy = $('#SparePartSelectID').clone().removeAttr('id');
            theCopy.find('input').each(function() {
                $(this).val('');
            })
            theCopy.find('button').removeAttr('disabled');
            theCopy.prependTo('.tbody_custom');
           // theCopy.appendTo('.tbody_custom');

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
        $('tbody').on('click', '.removeThirdParty', function() {
            $(this).parent().parent().remove();
        });

        function ThirdParty() {
            // destroying all select2 instances on the origin div
            $("#thirdPartyTable").find('select').select2().each(function(index, element) {
                $(element).select2('destroy');
            });

            // thirdPartyTable
            let theCopy = $('#addThirdPartyTrID').clone().removeAttr('id');
            theCopy.find('input').each(function() {
                $(this).val('');
            })
            theCopy.find('button').removeAttr('disabled');
            theCopy.prependTo('.tbody_addThirdParty');
          //  theCopy.appendTo('.tbody_addThirdParty');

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
        $('tbody').on('click', '.removeServiceCharge', function() {
            $(this).parent().parent().remove();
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
            theCopy.prependTo('.tbody_ServiceCharge');
            //theCopy.appendTo('.tbody_ServiceCharge');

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
            theCopy.find('input').each(function() {
                $(this).val('');
            })
            theCopy.find('button').removeAttr('disabled');
            //theCopy.appendTo('.tbody_note');
            theCopy.prependTo('.tbody_note');

            // reinitiating select for all selects in the complains div
            $('#notesTable').find('select').select2().each(function(index, element) {
                $(element).select2();
            });
        };
    </script>
@endsection
