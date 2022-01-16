@extends('layouts.main')

@section('title', 'Customer Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Customer Lists</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-success" data-toggle="modal"
                            data-target=".customerModal"><i class="fas fa-plus">&nbsp;</i> Create Customer
                            </button>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                        <th>Company</th>
                                        <th>Company Contact</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($customers as $customer)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $customer->name }}</td>
                                        <td>{{ $customer->phone }}</td>
                                        <td>{{ $customer->email }}</td>
                                        <td>{{ $customer->address }}</td>
                                        <td>
                                            @if ($customer->is_company == 1)
                                                <p>Company</p>
                                            @else
                                                 <p>Individual Person</p>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($customer->contact_number != NULL)
                                                <p>{{ $customer->contact_number }}</p>
                                            @else
                                                 <p>No Contact</p>
                                            @endif
                                        </td>

                                        <td>
                                            {{-- Edit --}}
                                            <button type="button" class="btn btn-success" data-toggle="modal"
                                            data-target="#EditCustomerModal_{{ $customer->id }}"><i class="far fa-edit"></i>
                                            </button>

                                            {{-- View --}}
                                            {{-- <button type="button" class="btn btn-info" data-toggle="modal"
                                            data-target=".customerModal"><i class="far fa-eye"></i>
                                            </button> --}}

                                            {{-- Delete --}}
                                            <a href="{{ route('customer_delete',['id'=> $customer->id]) }}" class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i>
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
 @include('modals.customer_create')


{{-- Edit Modal --}}
@foreach ($customers as $customer)

 <div class="modal fade " id="EditCustomerModal_{{ $customer->id }}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    {{-- <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Edit {{ $customer->name }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>


        <div class="modal-body">
           <form action="{{ route('customer_update',['id'=> $customer->id]) }}" method="POST">
               @csrf
               <div class="form-inline">
                   <input name="name" type="text" class="form-control mb-2 mr-2 col" value="{{ $customer->name }}">
                   <input name="address" type="text" class="form-control mb-2 ml-2 col" value="{{ $customer->address }}">
               </div>
               <div class="form-inline">
                   <input name="phone" type="text" class="form-control mb-2 mr-2 col" value="{{ $customer->phone }}">
                   <input name="email" type="email" class="form-control mb-2 ml-2 col" value="{{ $customer->email }}">
               </div>

               <label>Company</label>
            <div class="form-inline">
                    <select name="is_company" class="form-control mb-2 ml-2 col">
                      <option value="1">Company</option>
                      <option value="0">individual</option>
                    </select>
                  <input name="company_contact" type="text" class="form-control mb-2 ml-2 col" placeholder="Contact Number">
            </div>
               <button type="submit"  class="btn btn-primary">
                   <i class="fas fa-save">&nbsp;</i> Update
               </button>
           </form>
        </div>
      </div>
    </div> --}}
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myLargeModalLabel">Update {{ $customer->name }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('customer_update',['id'=> $customer->id]) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="custom-switch mt-2">
                            <input type="checkbox" value="1" name="is_company" class="custom-switch-input" onchange="toggleForm1()">
                            <span class="custom-switch-indicator"></span>
                            <span class="custom-switch-description">Company</span>
                        </label>
                    </div>
                    <div class="form-row" id="form-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="name" type="text" class="form-control" placeholder="Name" value="{{ $customer->name }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="address" type="text" class="form-control" placeholder="Address" value="{{ $customer->address }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="phone" type="text" class="form-control" placeholder="Contanct No"  value="{{ $customer->phone }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <select name="gender" class="form-control">
                                <option value="" selected disabled>Select Gender</option>
                                <option value="0">Male</option>
                                <option value="1">Female</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="email" type="email" class="form-control" placeholder="Email Address" value="{{ $customer->email }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-row toggled" id="form-4">
                        <div class="col-12">
                            <h6>Company</h6>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="company_name" type="text" class="form-control" placeholder="Company Name" value="{{ $customer->company_name }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="company_owner" type="text" class="form-control" placeholder="Company owner" value="{{ $customer->company_owner }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="contact_number" type="text" class="form-control" placeholder="Contact Number" value="{{ $customer->contact_number }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="compnay_address" type="text" class="form-control" placeholder="Company Address" value="{{ $customer->compnay_address }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="contact_person_name" type="text" class="form-control" placeholder="Contact Person Name" value="{{ $customer->contact_person_name }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <input name="contact_person_phone" type="text" class="form-control" placeholder="Contact Person Phone" value="{{ $customer->contact_person_phone }}">
                            </div>
                        </div>
                    </div>
                    <button type="submit" value="submit" class="btn btn-primary">
                        <i class="fas fa-save">&nbsp;</i> Update Customer
                    </button>
                </form>
            </div>
        </div>
    </div>
   </div>


   @endforeach
<script>
        function toggleForm1() {
        var element = document.getElementById("form-4");
        element.classList.toggle("toggled");
    }
</script>
