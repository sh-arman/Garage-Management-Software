@extends('layouts.main')

@section('title', 'Jointly Inventory | Top Gear Auto Service BD Ltd')

@section('content')
<div class="section-body">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h4>Jointly Vehicle Inventory</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('car_inventory_store') }}" method="POST">
                        @csrf
                    <div class="row justify-content-center">
                        <div class="col-md-4">
                            <div class="form-group mb-5">
                                <select name="job_id" class="form-control select2 " {{  isset( $job_id)? 'disabled':'required' }}  >
                                    <option value="">Select Job Card</option>
                                    @foreach ($jobs as $job)
                                          <option class="form-control" value="{{ $job->id }}" {{ isset( $job_id)? (( $job_id == $job->id )? 'selected': ''): '' }}>
                                            <b>Customer Name:&nbsp;&nbsp;{{ $job->customer->name }}</b>&nbsp;&nbsp;
                                            |
                                            <b>Job Card No:</b> &nbsp;{{ $job->job_card_no }}&nbsp;| <b>Registration Number:</b> &nbsp; {{ $job->vehicle->registration_number }}&nbsp;| <b>Model:</b> &nbsp; {{ $job->vehicle->model->name }}</option>
                                          @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div>
                        <input type="hidden" name="jobs_id" value="{{ $job_id }}">
                        Select All <input type="checkbox" id="select_all" aria-label="Checkbox for following text input">
                    <hr>
                 </div>


                        <div class="form-row align-items-center">

                           @foreach ($carparts as $data )
                           <div class="col-sm-12 col-md-6 col-lg-6 col-xl-4">
                            <div class="input-group mb-3">


                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <input type="checkbox" class="checkbox"  name="car_part_id[]" {{ isset($cart_inv_arr[$data->id])? 'checked' : '' }} value="{{ $data->id }}" aria-label="Checkbox for following text input">
                                    </div>
                                </div>
                                <input type="text" class="form-control"  name="car_part_name_{{ $data->id }}" value="{{ $data->car_part_name }}" placeholder="Description" readonly>
                                <div class="input-group-append">
                                    <div class="input-group-text p-0">
                                        <input type="text" class="form-control"  name="quantity_{{ $data->id }}" value="{{ isset($cart_inv_arr[$data->id])? $cart_inv_arr[$data->id] :1 }}" placeholder="Quantity" style="border-radius: 0 0.25rem 0.25rem  0; max-width:100px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                           @endforeach

                        </div>
                       <div class="text-center">
                        <button type="submit" value="submit" class="btn btn-primary col-sm-12 col-md-6 col-lg-6 col-xl-4">
                            <i class="fas fa-save">&nbsp;</i> Submit
                        </button>
                       </div>


                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@section('js')
//All Checkbox Selecctor
<script type="text/javascript">
    $(document).ready(function(){
        $('#select_all').on('click',function(){
            if(this.checked){
                $('.checkbox').each(function(){
                    this.checked = true;
                });
            }else{
                 $('.checkbox').each(function(){
                    this.checked = false;
                });
            }
        });

        $('.checkbox').on('click',function(){
            if($('.checkbox:checked').length == $('.checkbox').length){
                $('#select_all').prop('checked',true);
            }else{
                $('#select_all').prop('checked',false);
            }
        });
    });
    </script>
@endsection
