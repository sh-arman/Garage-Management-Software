@extends('layouts.main')

@section('title', 'Gate Pass Create | Top Gear Auto Service BD Ltd')

@section('content')

<div class="section-body">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary rounded-0">
                <div class="card-body text-center">
                    <h4 class="mb-0">Gate Pass Create</h4>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="">
                <form class="" action="{{ route('store_gatepass') }}" method="post">
                    @csrf
                    <div class="card">
                        <div class="card-body">
                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="card shadow-sm">
                                        <div class="card-header">
                                            <h4>Gate Pass Create</h4>
                                        </div>
                                        <div class="card-body ">
                                            <div class="form-group ">
                                                <label for="Select Job">Select Job <span class="text-danger">*</span></label>
                                                <select name="job_id" class="form-control select2 @error('job_id') is-invalid @enderror">
                                                    <option value="" selected disabled>Select Job Card</option>
                                                    @foreach ($jobs as $job)
                                                        <option class="form-control" value="{{ $job->id }}">
                                                            <b>Customer
                                                                Name:&nbsp;&nbsp;{{ $job->customer->name }}</b>&nbsp;&nbsp;
                                                            | <b>Job Card No:</b> &nbsp;{{ $job->job_card_no }}&nbsp;|
                                                            <b>Registration Number:</b>
                                                            &nbsp; {{ $job->vehicle->registration_number }}&nbsp;|
                                                            <b>Model:</b> &nbsp; {{ $job->vehicle->model->name }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                @error('job_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                                <div class="form-group">
                                                    <label for="">Out Time</label>
                                                    <input name="outtime" value="{{ date('Y-m-d h:i:s') }}"
                                                        type="text" class="form-control " readonly />
                                                </div>

                                            <div class="form-group">
                                                <label for="">Select Payment <span class="text-danger">*</span></label>
                                                <!-- Default unchecked -->
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" class="custom-control-input" id="notworked" name="payment"  value="notworked">
                                                    <label class="custom-control-label" for="notworked">Not Worked</label>
                                                </div>

                                                <!-- Default checked -->
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" class="custom-control-input" id="paid" name="payment" value="paid">
                                                    <label class="custom-control-label" for="paid">Paid</label>
                                                </div>

                                                <!-- Default checked -->
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" class="custom-control-input" id="due" name="payment"  value="due">
                                                    <label class="custom-control-label" for="due">Partially Paid</label>
                                                </div>

                                                <!-- Default checked -->
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" class="custom-control-input" id="unpaid" name="payment"  value="unpaid">
                                                    <label class="custom-control-label" for="unpaid">UnPaid</label>
                                                </div>

                                                @error('payment')
                                                    <span class="text-danger">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <button type="submit" value="submit" class="btn btn-primary">
                                                <i class="fas fa-save">&nbsp;</i> Save
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection


@section('js')
    <script>
        //car receive
        $('.ServiceCharge').on('click', function() {
            ServiceCharge();
        });
        // Remove
        $('tbody').on('click', '.removeServiceCharge', function() {
            $(this).parent().parent().remove();
        });

        function ServiceCharge() {
            $('#addServiceChargeTrSL').clone().removeAttr('id').appendTo('.tbody_ServiceCharge');
        };
    </script>
@endsection
