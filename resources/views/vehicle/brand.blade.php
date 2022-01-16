@extends('layouts.main')

@section('title', 'Vehicle Brand Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Vehicle Brand Lists</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-success" data-toggle="modal"
                            data-target=".add_new_brand"><i class="fas fa-plus">&nbsp;</i> Create Brand
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 120px;">#</th>
                                        <th>Name</th>
                                        <th class="text-center" style="width: 120px;">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($VehicleBrands as $VehicleBrand)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $VehicleBrand->name }}</td>
                                        <td class="text-center">
                                            {{-- Edit --}}
                                            <button type="button" class="btn btn-success" data-toggle="modal"
                                            data-target="#EditVehicleModal_{{ $VehicleBrand->id }}"><i class="far fa-edit"></i>
                                            </button>

                                            {{-- View --}}
                                            {{-- <button type="button" class="btn btn-info" data-toggle="modal"
                                            data-target=".customerModal"><i class="far fa-eye"></i>
                                            </button> --}}

                                            {{-- Delete --}}
                                            <a href="{{ route('vehicle_brand_delete',['id'=> $VehicleBrand->id]) }}" class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i>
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
@include('modals.vehicle_brand_create')



{{-- Edit Modal --}}
@foreach ($VehicleBrands as $VehicleBrand)

 <div class="modal fade " id="EditVehicleModal_{{ $VehicleBrand->id }}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Edit {{ $VehicleBrand->name }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
           <form action="{{ route('vehicle_brand_update',['id'=> $VehicleBrand->id]) }}" method="POST">
               @csrf
            <div class="form-row">
                <input name="name" type="text" class="form-control mb-2 ml-2 col" value="{{ $VehicleBrand->name }}" required>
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
