@extends('layouts.main')

@section('title', 'Vendor Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Vendor Lists</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target=".VendorCreateModal"><i class="fas fa-plus">&nbsp;</i> Create Vendor
                            </button>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th class="col-1 text-center" style="width: 100px;">#</th>
                                        <th>Vendor Type</th>
                                        <th>Company Information</th>
                                        <th>Supplier Information</th>
                                        <th class="text-center" style="width: 120px;">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($vendors as $vendor)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            {{ ($vendor->vendor_type == 'thirdparty') ? 'Third Party' : ''}}
                                            {{ ($vendor->vendor_type == 'sparepart') ? 'Spare Part' : ''}}
                                            {{ ($vendor->vendor_type == 'topgear') ? 'Top Gear' : ''}}
                                        </td>
                                        <td>
                                            <p><b>Name:</b>  {{ $vendor->company_name }}</p>
                                            <p><b>Phone:</b> {{ $vendor->company_phone }}</p>
                                            <p><b>Email:</b> {{ $vendor->company_email }}</p>
                                            <p><b>Address:</b> {{ $vendor->company_address }}</p>
                                            <p><b>Website:</b> {{ $vendor->company_website }}</p>
                                            <p><b>Post Code:</b> {{ $vendor->company_postal_code }}</p>
                                        </td>
                                        <td>
                                            <p><b>Name:</b> {{ $vendor->supplier_name }}</p>
                                            <p><b>Phone:</b> {{ $vendor->supplier_phone }}</p>
                                            <p><b>Email:</b> {{ $vendor->supplier_email }}</p>
                                            <p><b>NID:</b> {{ $vendor->supplier_nid }}</p>
                                            <p><b>Trade Licence:</b> {{ $vendor->supplier_trade_licence }}</p>
                                            <p><b>ETIN:</b> {{ $vendor->supplier_etin }}</p>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-success" data-toggle="modal"
                                            data-target="#EditVendorModal_{{ $vendor->id }}"><i class="far fa-edit"></i>
                                            </button>
                                            <a href="{{ route('vendor_delete',$vendor->id) }}" class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i>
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


{{-- Create Modal --}}
@include('modals.vendor_create')


@foreach ($vendors as $vendor)

{{-- Edit Modal --}}
 <div class="modal fade " id="EditVendorModal_{{ $vendor->id }}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Edit </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form action="{{ route('vendor_update', $vendor->id) }}" method="POST">
                @csrf
             <div class="form-group mt-2">
             <label for="" class="d-block">Select Vendor Type <span class="text-danger">*</span></label>
                 <div class="input-group mb-3" >
                     <select name="vendor_type" class="form-control" required>
                        <option value="">Select Type</option>
                        <option value="sparepart" {{$vendor->vendor_type == "sparepart"  ? 'selected' : ''}}>Spare Part</option>
                        <option value="thirdparty" {{$vendor->vendor_type == "thirdparty"  ? 'selected' : ''}}>Third Party</option>
                        <option value="topgear" {{$vendor->vendor_type == "topgear"  ? 'selected' : ''}}>Top Gear</option>
                        {{-- @foreach($vendor as $v)
                            <option value="{{ $shopping->id }}" {{$company->shopping_id == $shopping->id  ? 'selected' : ''}}>{{ $shopping->fantasyname}}</option>
                        @endforeach --}}
                     </select>
                 </div>
             </div>
             <div class="form-row">
                 <div class="form-group col">
                     <label for="inputEmail4">Company Name</label>
                     <input name="company_name" type="text" class="form-control " value="{{ $vendor->company_name }}" >
                 </div>
                 <div class="form-group col">
                     <label for="inputEmail4">Company Phone Number</label>
                     <input name="company_phone" type="text" class="form-control " value="{{ $vendor->company_phone }}">
                 </div>
                 <div class="form-group col">
                     <label for="inputEmail4">Company Email Address</label>
                     <input name="company_email" type="text" class="form-control " value="{{ $vendor->company_email }}">
                 </div>
             </div>

             <div class="form-row">
                 <div class="form-group col">
                     <label for="inputEmail4">Company Website Link</label>
                     <input name="company_website" type="text" class="form-control mb-2 mr-2 col" value="{{ $vendor->company_website }}" >
                 </div>
                 <div class="form-group col">
                     <label for="inputEmail4">Company Address</label>
                     <input name="company_address" type="text" class="form-control mb-2 ml-2 col"  value="{{ $vendor->company_address }}">
                 </div>
                 <div class="form-group col">
                     <label for="inputEmail4">Company Postal Code</label>
                     <input name="company_postal_code" type="text" class="form-control mb-2 ml-2 col" value="{{ $vendor->company_postal_code }}">
                 </div>
             </div>

             <div class="form-row">
                 <div class="form-group col">
                     <label for="inputEmail4">Supplier Name <span class="text-danger">*</span></label>
                     <input name="supplier_name" type="text" class="form-control mb-2 mr-2 col" value="{{ $vendor->supplier_name }}" required>
                 </div>
                 <div class="form-group col">
                     <label for="inputEmail4">Supplier Phone Number <span class="text-danger">*</span></label>
                     <input name="supplier_phone" type="text" class="form-control mb-2 ml-2 col" value="{{ $vendor->supplier_phone }}" required>
                 </div>
                 <div class="form-group col">
                     <label for="inputEmail4">Supplier Email</label>
                     <input name="supplier_email" type="text" class="form-control mb-2 ml-2 col" value="{{ $vendor->supplier_email }}" >
                 </div>
             </div>

             <div class="form-row">
                <div class="form-group col">
                    <label for="inputEmail4">Supplier NID</label>
                    <input name="supplier_nid" type="text" class="form-control mb-2 mr-2 col" placeholder="Supplier NID" value="{{ $vendor->supplier_nid }}">
                </div>
                <div class="form-group col">
                    <label for="inputEmail4">Supplier Trade Licence</label>
                    <input name="supplier_trade_licence" type="text" class="form-control mb-2 ml-2 col" placeholder="Supplier Trade Licence" value="{{ $vendor->supplier_trade_licence }}">
                </div>
                <div class="form-group col">
                    <label for="inputEmail4">Supplier ETIN</label>
                    <input name="supplier_etin" type="text" class="form-control mb-2 ml-2 col" placeholder="Supplier ETIN" value="{{ $vendor->supplier_etin }}">
                </div>
            </div>

                <button type="submit" value="submit" class="btn btn-primary">
                    <i class="fas fa-save">&nbsp;</i> Update
                </button>
            </form>
        </div>
      </div>
    </div>
   </div>
   @endforeach
