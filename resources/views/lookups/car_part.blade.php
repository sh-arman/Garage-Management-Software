@extends('layouts.main')

@section('title', 'Car Look Up | Top Gear Auto Service BD Ltd')

@section('content')

<div class="section-body">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary rounded-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="mb-0">Car Look Up</h4>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="">
                <form action="#">
                    <div class="form-row">
                        <div class="col-md-12">
                            <div class="card shadow-sm">
                                <div class="card-header justify-content-between"><h4 class="d-block">Category</h4>
                                    <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target=".category_modal">
                                        <i class="fa fa-plus"></i>
                                        Add New
                                    </button>
                                    </div>
                                <div class="card-body">

                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Category Name</th>
                                                    <th style="width: 152px;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($carparts as $carpart)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ isset($carpart->car_part_name) ? $carpart->car_part_name : 0}}</td>
                                                    <td>
                                                        <button type="button" class="btn btn-success" data-toggle="modal" data-target=".category_modal_edit_{{ $carpart->id }}">
                                                            <i class="fas fa-edit">&nbsp;</i>
                                                        </button>
                                                        <a href="{{ route('car_part_delete',$carpart->id) }}" class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i></a>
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
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


<!-- Category create -->
<div class="modal fade category_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myLargeModalLabel">Add Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body pt-3">
                <form action="{{ route('car_part_create') }}" method="POST">
                    @csrf
                    <div class="form-row justify-content-center">
                        <div class="col-md-12">
                            <div class="form-group">
                                <input name="car_part_name" type="text" class="form-control" placeholder="Car parts name" required/>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save">&nbsp;</i> Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@foreach ($carparts as $carpart)
<div class="modal fade category_modal_edit_{{ $carpart->id }}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myLargeModalLabel">Update Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body pt-3">
                <form action="{{ route('car_part_update', $carpart->id) }}" method="POST">
                    @csrf
                    <div class="form-row justify-content-center">
                        <div class="col-md-12">
                            <div class="form-group">
                                <input name="car_part_name" type="text" class="form-control" value="{{ $carpart->car_part_name }}" required/>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save">&nbsp;</i> Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
{{-- @include('modals.customer_create') --}}
