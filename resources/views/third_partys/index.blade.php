@extends('layouts.main')

@section('title', 'Third Party  Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Third Party Lists</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                            data-target="#CreateThirdPartyModal"><i class="fas fa-plus">&nbsp;</i> Create Third Party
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
                                        <th>Description</th>
                                        {{-- <th>Amount</th> --}}
                                        <th class="text-center" style="width: 120px;">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    {{-- {{ dd($vendors); }} --}}
                                    @foreach ($thirdParties as $thirdParty)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $thirdParty->vendor->company_name }}</td>
                                        <td>{{ $thirdParty->description }}</td>
                                        {{-- <td>{{ $thirdParty->amount }}</td> --}}

                                        <td class="text-center">
                                            <button type="button" class="btn btn-success" data-toggle="modal"
                                            data-target="#EditThirdPartyModal_{{ $thirdParty->id }}"><i class="far fa-edit"></i>
                                            </button>
                                            <a href="{{ route('third_party_delete',['id'=> $thirdParty->id]) }}" class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i>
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
 @include('modals.third_party_create')
{{-- Edit Modal --}}
@foreach ($thirdParties as $thirdParty)
 <div class="modal fade " id="EditThirdPartyModal_{{ $thirdParty->id }}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Edit {{ $thirdParty->name }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-4">
           <form action="{{ route('third_party_update',['id'=> $thirdParty->id]) }}" method="POST">
               @csrf
               <div class="form-row">
                <div class="form-group col">
                    <select name="vendor_id" class="form-control col" required>
                        <option selected disabled value="">Select Vendor</option>
                        @foreach ($vendors as $vendor)
                            <option value="{{ $vendor->id }}" {{$thirdParty->vendor->id == $vendor->id  ? 'selected' : ''}}>{{ $vendor->company_name }}</option>
                        @endforeach
                    </select>
                </div>

                <input name="description" type="text" class="form-control mb-2 ml-2 col" value="{{ $thirdParty->description }}" required>
                {{-- <input name="amount" type="number" class="form-control mb-2 ml-2 col"  value="{{ $thirdParty->amount }}"> --}}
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
