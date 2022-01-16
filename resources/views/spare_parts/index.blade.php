@extends('layouts.main')

@section('title', 'Spare Part Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Spare Part Lists</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                            data-target=".SparePartsModal"><i class="fas fa-plus">&nbsp;</i> Create Spare Part
                            </button>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 120px;">#</th>
                                        <th>Vendor Name</th>
                                        {{-- <th>Parts Code</th> --}}
                                        <th>Name</th>
                                        {{-- <th>Unit Price</th> --}}
                                        <th class="text-center" style="width: 120px;">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($parts as $part)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $part->vendor->company_name }}</td>
                                        {{-- <td>{{ $part->code_no }}</td> --}}
                                        <td>{{ $part->name }}</td>
                                        {{-- <td>{{ $part->price }}</td> --}}
                                        <td class="text-center">
                                            {{-- Edit --}}
                                            <button type="button" class="btn btn-success" data-toggle="modal"
                                            data-target="#EditPartModal_{{ $part->id }}"><i class="far fa-edit"></i>
                                            </button>
                                            <a href="{{ route('sparepart_delete',['id'=> $part->id]) }}" class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i>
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
@include('modals.spare_part_create')



{{-- Edit Modal --}}
@foreach ($parts as $part)

 <div class="modal fade " id="EditPartModal_{{ $part->id }}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Edit</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-4">
           <form action="{{ route('sparepart_update',$part->id) }}" method="POST">
               @csrf
            <div class="form-row">
                <div class="form-group col">
                    <select name="vendor_id" class="form-control" required>
                        <option selected disabled value="">Select Vendor</option>
                        @foreach ($vendors as $vendor)
                        <option value="{{ $vendor->id }}" {{$part->vendor->id == $vendor->id  ? 'selected' : ''}}>{{ $vendor->company_name }}</option>
                        @endforeach
                      </select>
                </div>
                {{-- <input name="code_no" type="text" class="form-control mb-2 mr-2 col" value="{{ $part->code_no }}" placeholder="Parts Code."> --}}
                <input name="name" type="text" class="form-control mb-2 ml-2 col" value="{{ $part->name }}" placeholder="Parts Name" required>
                {{-- <input name="price" type="text" class="form-control mb-2 ml-2 col"  value="{{ $part->price }}"> --}}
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
