@extends('layouts.main')

@section('title', 'referrers Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>referrers Lists</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-success" data-toggle="modal"
                            data-target=".referrerModal"><i class="fas fa-plus">&nbsp;</i> Create Referral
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
                                        <th>Nid</th>
                                        <th>Bank Name</th>
                                        <th>Branch</th>
                                        <th>Ac No</th>
                                        <th>No.of Reffered</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($referrers as $referrer)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $referrer->name }}</td>
                                        <td>{{ $referrer->phone }}</td>
                                        <td>{{ $referrer->email }}</td>
                                        <td>{{ $referrer->nid }}</td>
                                        <td>{{ $referrer->bank_name }}</td>
                                        <td>{{ $referrer->bank_branch }}</td>
                                        <td>{{ $referrer->ac_no }}</td>
                                        <td> 1 </td>

                                         <td>
                                            {{-- Edit --}}
                                            <button type="button" class="btn btn-success" data-toggle="modal"
                                            data-target="#EditreferrerModal_{{ $referrer->id }}"><i class="far fa-edit"></i>
                                            </button>

                                            {{-- View --}}
                                            {{-- <button type="button" class="btn btn-info" data-toggle="modal"
                                            data-target=".referrerModal"><i class="far fa-eye"></i>
                                            </button> --}}

                                            {{-- Delete --}}
                                            {{-- <a href="{{ route('referrer_delete',['id'=> $referrer->id]) }}" class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i>
                                            </a> --}}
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
 @include('modals.referrer_create')


{{-- Edit Modal --}}
{{-- @foreach ($referrers as $referrer)

 <div class="modal fade " id="EditreferrerModal_{{ $referrer->id }}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myLargeModalLabel">Update {{ $referrer->name }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('referrer_update',['id'=> $referrer->id]) }}" method="POST">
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
                                <input name="name" type="text" class="form-control" placeholder="Name" value="{{ $referrer->name }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="address" type="text" class="form-control" placeholder="Address" value="{{ $referrer->address }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="phone" type="text" class="form-control" placeholder="Contanct No"  value="{{ $referrer->phone }}" required>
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
                                <input name="email" type="email" class="form-control" placeholder="Email Address" value="{{ $referrer->email }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-row toggled" id="form-4">
                        <div class="col-12">
                            <h6>Company</h6>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="company_name" type="text" class="form-control" placeholder="Company Name" value="{{ $referrer->company_name }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="company_owner" type="text" class="form-control" placeholder="Company owner" value="{{ $referrer->company_owner }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="contact_number" type="text" class="form-control" placeholder="Contact Number" value="{{ $referrer->contact_number }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="compnay_address" type="text" class="form-control" placeholder="Company Address" value="{{ $referrer->compnay_address }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="contact_person_name" type="text" class="form-control" placeholder="Contact Person Name" value="{{ $referrer->contact_person_name }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <input name="contact_person_phone" type="text" class="form-control" placeholder="Contact Person Phone" value="{{ $referrer->contact_person_phone }}">
                            </div>
                        </div>
                    </div>
                    <button type="submit" value="submit" class="btn btn-primary">
                        <i class="fas fa-save">&nbsp;</i> Update referrer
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
</script> --}}
