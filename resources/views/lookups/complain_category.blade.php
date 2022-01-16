@extends('layouts.main')

@section('title', 'Complain Category | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="form-row">
            <div class="col-12">
                <div class="card card-primary rounded-0 shadow-sm">
                    <div class="card-body text-center">
                        <h4 class="mb-0">Complain Category & Sub-Category</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header justify-content-between">
                        <h4 class="d-block">Category</h4>
                        {{-- <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target=".add_new_car_lookup"> <i class="fa fa-plus"></i> Add New</button> --}}
                    </div>
                    <div class="card-body">
                        <form action="{{ route('complain_category_store') }}" method="POST">
                            @csrf
                            <div class="form-row align-items-center">
                                <div class="form-group col-md-10">
                                    <input name="name" type="text" class="form-control" placeholder="Category Name" required>
                                </div>
                                <div class="form-group col">
                                    <button class="btn btn-primary">Save </button>
                                </div>
                            </div>
                        </form>


                        <table class="table table-bordered " id="tableExport1">
                            <thead>
                                <tr>
                                    <th class="text-left">Category</th>
                                    <th class="text-center w-25">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($complainCategories as $complainCategory)
                                {{-- {{ dd($complainCategory) }} --}}
                                    <tr>
                                        <td class="text-left">{{ $complainCategory->name }}</td>
                                        <td class="text-center">
                                            <button class="btn btn-action btn-info" data-toggle="modal" data-target=".editCategory_{{ $complainCategory->id }}"><i class="fa fa-edit"></i></button>
                                            <a href="{{ route('complain_category_delete', $complainCategory->id) }}" class="btn btn-action btn-danger"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header justify-content-between">
                        <h4 class="d-block">Sub-Category</h4>
                        {{-- <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target=".add_new_car_receive"> <i class="fa fa-plus"></i> Add New</button> --}}
                    </div>
                    <div class="card-body">
                        <form action="{{ route('complain_sub_category_store') }}" method="post">
                            @csrf
                            <div class="form-row align-items-center">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <select name="complain_category_id" class="form-control select2" required>
                                            <option selected disabled value="">Select Category</option>
                                            @foreach ($complainCategories as $complainCategory)
                                                <option value="{{ $complainCategory->id }}">
                                                    {{ $complainCategory->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group col">
                                        <input name="name" type="text" class="form-control" placeholder="Sub Category Name" required>
                                    </div>
                                </div>
                                <div class="form-group col">
                                    <button class="btn btn-primary">Save </button>
                                </div>
                            </div>
                        </form>

                        <table class="table table-bordered " id="tableExport">
                            <thead>
                                <tr>
                                    <th class="text-left">Category name</th>
                                    <th class="text-left">Sub Category Name</th>
                                    <th class="text-center w-25">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($complainSubCategories as $complainSubCategory)
                                    <tr>
                                        <td class="text-left">{{ $complainSubCategory->complainCategory->name }}</td>
                                        <td class="text-left">{{ $complainSubCategory->name }}</td>
                                        {{-- <td class="text-left">{{ isset($complainSubCategory->complainCategory->name) }}</td>
                                        <td class="text-left">{{ isset($complainSubCategory->name) }}</td> --}}
                                        <td class="text-center">
                                            <button class="btn btn-action btn-info" data-toggle="modal" data-target=".editSubCategory_{{ $complainSubCategory->id }}"><i class="fa fa-edit"></i></button>
                                            <a href="{{ route('complain_sub_category_delete', $complainSubCategory->id) }}" class="btn btn-action btn-danger"><i class="fa fa-trash"></i></a>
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

@endsection


{{-- category --}}
@foreach ($complainCategories as $complainCategory)
    <div class="modal fade editCategory_{{ $complainCategory->id }}" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myLargeModalLabel">Edit {{ $complainCategory->name }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body mt-2">
                    <form action="{{ route('complain_category_update', $complainCategory->id) }}" method="post">
                        @csrf

                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <input name="name" type="text" class="form-control" value="{{ $complainCategory->name }}" required placeholder="Category Name">
                            </div>
                        </div>

                        <div >
                            <button type="submit" value="submit" class="btn btn-primary"><i class="fas fa-save">&nbsp;</i>Update</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

{{-- subCategory --}}

@foreach ($complainSubCategories as $complainSubCategory)
    <div class="modal fade editSubCategory_{{ $complainSubCategory->id }}" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myLargeModalLabel">Edit {{ $complainSubCategory->name }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body mt-2">
                    <form action="{{ route('complain_sub_category_update', $complainSubCategory->id) }}" method="post">
                        @csrf
                        <div class="form-row">

                        <div class="form-group col">
                            <select name="complain_category_id" class="form-control select2">
                                <option selected disabled>Select Category</option>
                                @foreach ($complainCategories as $complainCategory)
                                    <option value="{{ $complainCategory->id }}" {{$complainSubCategory->complainCategory->id == $complainCategory->id ? 'selected' : ''}}>{{ $complainCategory->name }}</option>
                                @endforeach
                            </select>
                        </div>

                            <div class="form-group col">
                                <input name="name" type="text" class="form-control" value="{{ $complainSubCategory->name }}" placeholder="Sub Category Name" required>
                            </div>
                        </div>
                        <div class="">
                            <button type="submit" value="submit" class="btn btn-primary"><i class="fas fa-save">&nbsp;</i>Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach
