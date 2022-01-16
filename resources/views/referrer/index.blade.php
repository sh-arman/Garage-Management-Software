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
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target=".referrerModal"><i
                                    class="fas fa-plus">&nbsp;</i> Create Referral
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
                                            <td> {{ count($referrer->jobs) }} </td>

                                            <td>
                                                {{-- Edit --}}
                                                <button type="button" class="btn btn-success" data-toggle="modal"
                                                    data-target="#EditreferrerModal_{{ $referrer->id }}"><i
                                                        class="far fa-edit"></i>
                                                </button>

                                                {{-- View --}}
                                                <button type="button" class="btn btn-info" data-toggle="modal"
                                                    data-target="#ViewReferrerModal_{{ $referrer->id }}"><i class="far fa-eye"></i>



                                                </button>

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
@foreach ($referrers as $referrer)

    <div class="modal fade " id="EditreferrerModal_{{ $referrer->id }}" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myLargeModalLabel">Update {{ $referrer->name }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('referrer_update', ['id' => $referrer->id]) }}" method="POST">
                        @csrf
                        <div class="form-row" id="form-1">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input name="name" type="text" class="form-control" placeholder="Name" required
                                        value="{{ $referrer->name }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <input name="phone" type="text" class="form-control" placeholder="Contact No"
                                        value="{{ $referrer->phone }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <input name="email" type="email" class="form-control" placeholder="email"
                                        value="{{ $referrer->email }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <input name="nid" type="text" class="form-control" placeholder="Nid No"
                                        value="{{ $referrer->nid }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <input name="bank_name" type="text" class="form-control" placeholder="Bank Name"
                                        value="{{ $referrer->bank_name }}">
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <input name="bank_branch" type="text" class="form-control"
                                        placeholder="Bank Branch" value="{{ $referrer->bank_branch }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <input name="ac_no" type="Number" class="form-control" placeholder="Ac No"
                                        value="{{ $referrer->ac_no }}">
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
    <div class="modal fade " id="ViewReferrerModal_{{ $referrer->id }}" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myLargeModalLabel"></h5>
                    <button type="button" class="close" data-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover"
                                style="width:100%;">
                                {{-- <table id="table_id" class="display" style="width:100%"> --}}

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Job Card No</th>
                                        <th>Customer</th>
                                        <th>Vehicle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($referrer->jobs))
                                    @foreach ($referrer->jobs as $job)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $job->job_card_no }}</td>
                                        <td>ID: {{ $job->customer->id }}<br>
                                            Name: {{ $job->customer->name }}<br>
                                            Phone: {{ $job->customer->phone }}<br>
                                            Email: {{ $job->customer->email }}
                                        </td>
                                         <td>
                                            @if (isset($job->vehicle->registration_number))
                                            Registration No:{{ $job->vehicle->registration_number }}
                                            Chesis No:{{ $job->vehicle->chesis_number }}
                                        @endif
                                         </td>
                                    </tr>
                                    @endforeach
                                    @endif
                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endforeach


{{-- View --}}
