@extends('layouts.main')

@section('title', 'Service Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Service Lists</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                            data-target=".ServiceChargeModal"><i class="fas fa-plus">&nbsp;</i> Create Service
                            </button>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 100px;">#</th>
                                        <th>Service Category</th>
                                        {{-- <th>Code</th> --}}
                                        <th>Amount</th>
                                        <th>Description</th>
                                        <th class="text-center" style="width: 120px;">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($ServiceCharges as $ServiceCharge)
                                    {{-- {{ dd($ServiceCharge) }} --}}
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $ServiceCharge->serviceCategory->name }}</td>
                                        {{-- <td>{{ $ServiceCharge->code }}</td> --}}
                                        <td>{{ $ServiceCharge->amount }}</td>
                                        <td>{{ $ServiceCharge->description }}</td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-success" data-toggle="modal"
                                            data-target="#EditServiceChargeModal_{{ $ServiceCharge->id }}"><i class="far fa-edit"></i>
                                            </button>
                                            <a href="{{ route('service_charge_delete',['id'=> $ServiceCharge->id]) }}" class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i>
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
@include('modals.service_charge_create')

{{-- Edit Modal --}}
@foreach ($ServiceCharges as $ServiceCharge)

 <div class="modal fade " id="EditServiceChargeModal_{{ $ServiceCharge->id }}" style="overflow: hiden" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Edit {{ $ServiceCharge->name }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-4">
           <form action="{{ route('service_charge_update',['id'=> $ServiceCharge->id]) }}" method="POST">
               @csrf
               <div class="form-row">
                <div class="form-group col">
                    <select name="service_category_id" class="form-control select2" required>
                    <option selected disabled value="">Select Service Category</option>
                        @foreach ($serviceCategories as $serviceCategory)
                            {{-- <option value="{{ $serviceCategory->id }}">{{ $serviceCategory->name }}</option> --}}
                            <option value="{{ $serviceCategory->id }}" {{ $ServiceCharge->serviceCategory->id == $serviceCategory->id ? 'selected' : ''}}>{{ $serviceCategory->name }}</option>
                        @endforeach
                    </select>
                </div>
                <input name="description" type="text" class="form-control mb-2 ml-2 col" placeholder="Description" value="{{ $ServiceCharge->description }}">
                {{-- <input name="code" type="text" class="form-control mb-2 ml-2 col" placeholder="Code" value="{{ $ServiceCharge->code }}" required> --}}
                <input name="amount" type="text" class="form-control mb-2 ml-2 col" placeholder="Amount" value="{{ $ServiceCharge->amount }}" required>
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
