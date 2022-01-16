@extends('layouts.main')

@section('title', 'Invoice Create | Top Gear Auto Service BD Ltd')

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
                        <h4>Add Invoice</h4>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="">
                    <form class="" action="{{ route('invoice_store') }}" method="post">
                        @csrf
                        <div class="card">

                            <div class="card-header">
                                <h4>1. Job Card <span class="text-danger">*</span></h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <select name="job_id" class="form-control select2" required>
                                        <option value="" selected disabled>Select Job Card</option>
                                        @foreach ($jobs as $job)
                                            <option class="form-control" value="{{ $job->id }}">
                                                <b>Customer
                                                    Name:&nbsp;&nbsp;{{ $job->customer->name }}</b>&nbsp;&nbsp;|
                                                <b>Job Card No:</b> &nbsp;{{ $job->job_card_no }}&nbsp;|
                                                <b>Registration Number:</b> &nbsp;
                                                {{ $job->vehicle->registration_number }}&nbsp;|
                                                <b>Brand:</b> &nbsp;{{ $job->vehicle->brand->name }}
                                                <b>-Model:</b> &nbsp;{{ $job->vehicle->model->name }}
                                                <b>-Year:</b> &nbsp;{{ $job->vehicle->year }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            {{-- 4. Service Charge --}}
                            <div class="card-header">
                                <h4>2. Service <span class="text-danger">*</span></h4>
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
                                            {{-- <td>
                                                <select name="service_category_id[]" class=" form-control">
                                                    <option value="" selected disabled>Select Service Category</option>

                                                    @foreach ($serviceCategories as $serviceCategory)
                                                        <option value="{{ $serviceCategory->id }}">{{ $serviceCategory->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td> --}}

                                            <td>
                                                <select name="service_charge_id[]" onchange="setAmount(this)" class="select2 form-control" required>
                                                    <option value="" selected disabled>Select Service</option>
                                                    @foreach ($serviceCharges as $serviceCharge)
                                                        <option value="{{ $serviceCharge->id }}_{{$serviceCharge->amount}}">
                                                            {{ $serviceCharge->description }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            <td><input name="service_charge_amount[]" type="number" class="form-control unitPrice" placeholder="Amount" ></td>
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

                            {{-- Invoice Notes --}}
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
                                                <select name="note_id[]" class=" select2 form-control ">
                                                    <option value="" selected disabled>Select Note</option>
                                                    @foreach ($notes as $note)
                                                        <option value="{{ $note->id }}">{{ $note->note }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="col-1">
                                                <button type="button" class="btn btn-danger form-control removeNote" disabled>
                                                    <i class="fas fa-trash-alt">&nbsp;</i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                {{-- <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save">&nbsp;</i>Save</button>
                                </div> --}}
                            </div>

                             {{-- Discount --}}
                             <div class="card-header">
                                <h4>Discount</h4>
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td><input name="invoice_discount" type="number" class="form-control" placeholder="Discount In BDT"></td>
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

@include('modals.service_charge_create')


@section('js')
<script>
$(document).ready(function() {
            // invokes select2 for all selects
            $(document).find('select').select2().each(function(index, element) {
                $(element).select2();
            });
        });

        //Parts Wise Qty
        function setAmount(element) {
            var partDetails = $(element).val();
            var explodeDetails = partDetails.split("_");
            var price = explodeDetails[1];
            $(element).parent().parent('tr').find('.unitPrice').val(price);
            console.log(price);
        }

        function calCulateTotal(element) {
            var price = $(element).parent().parent('tr').find('.unitPrice').val();;
            var quantity = $(element).val();
            var total = price * quantity;

            $(element).parent().parent('tr').find('.amount').val(total);
            console.log(total);
        }



        //Service Charge
        $('.ServiceCharge').on('click', function() {
            ServiceCharge();
        });
        // Remove
        $('tbody').on('click', '.removeServiceCharge', function() {
            $(this).parent().parent().remove();
        });

        function ServiceCharge() {
        $("#serviceChargeTable").find('select').select2().each(function(index, element) {
            $(element).select2('destroy');
        });

        let theCopy = $('#addServiceChargeTrSL').clone().removeAttr('id');
        theCopy.find('button').removeAttr('disabled');
       // theCopy.appendTo('.tbody_ServiceCharge');
        theCopy.prependTo('.tbody_ServiceCharge');

        // reinitiating select for all selects in the complains div
        $('#serviceChargeTable').find('select').select2().each(function(index, element) {
                $(element).select2();
            });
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
       // theCopy.appendTo('.tbody_note');
        theCopy.prependTo('.tbody_note');


        // reinitiating select for all selects in the complains div
        $('#notesTable').find('select').select2().each(function(index, element) {
            $(element).select2();
        });
    };
 </script>
 @endsection
