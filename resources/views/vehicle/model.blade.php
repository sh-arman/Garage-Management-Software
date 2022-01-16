@extends('layouts.main')

@section('title', 'Vehicle Model Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Vehicle Model Lists</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-success" data-toggle="modal"
                            data-target=".add_new_model"><i class="fas fa-plus">&nbsp;</i> Create Model
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 120px;">#</th>
                                        <th>Brand Name</th>
                                        <th>Model Name</th>
                                        <th class="text-center" style="width: 120px;">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($VehicleModels as $VehicleModel)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $VehicleModel->brand->name }}</td>
                                        <td>{{ $VehicleModel->name }}</td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#EditVehicleModelModal_{{ $VehicleModel->id }}"><i class="far fa-edit"></i>
                                            </button>
                                            <a href="{{ route('vehicle_model_delete',['id'=> $VehicleModel->id]) }}" class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i>
                                            </a>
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


 <!-- Create modal -->
@include('modals.vehicle_model_create')



{{-- Edit Modal --}}
@foreach ($VehicleModels as $VehicleModel)

 <div class="modal fade " id="EditVehicleModelModal_{{ $VehicleModel->id }}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-md">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Edit {{ $VehicleModel->name }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>


        <div class="modal-body mt-2">
           <form action="{{ route('vehicle_model_update',['id'=> $VehicleModel->id]) }}" method="POST">
               @csrf
                <div class="row">
                <div class="form-group col">
                    <select name="vehicle_brand_id" class="form-control select2" required>
                        <option selected disabled value="">Select Brand</option>
                        @foreach ($VehicleBrands as $vb)
                            <option value="{{ $vb->id }}" {{$VehicleModel->brand->id == $vb->id ? 'selected' : ''}}>{{ $vb->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col">
                    <input name="name" type="text" class="form-control" value="{{ $VehicleModel->name }}" required>
                </div>
            </div>

               <button type="submit"  class="btn btn-primary">
                   <i class="fas fa-save">&nbsp;</i> Update
               </button>
           </form>
        </div>


      </div>
    </div>
   </div>
   @endforeach
