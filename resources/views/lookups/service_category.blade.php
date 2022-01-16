@extends('layouts.main')
@section('title', 'Service loop Up Lists | Top Gear Auto Service BD Ltd')
@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Service loop Up Lists</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                            data-target=".ServiceLoopUpCreateModal"><i class="fas fa-plus">&nbsp;</i> Create
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th class="col-2">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($serviceCategories as $serviceCategory)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $serviceCategory->name }}</td>
                                        <td>
                                            <button type="button" class="btn btn-success" data-toggle="modal"
                                            data-target="#EditServiceCategoryModal_{{ $serviceCategory->id }}"><i class="far fa-edit"></i>
                                            </button>
                                            <a href="{{ route('service_category_delete',$serviceCategory->id) }}" class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i>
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
@include('modals.service_lookup_create')


{{-- Edit Modal --}}
@foreach ($serviceCategories as $serviceCategory)
<div class="modal fade" id="EditServiceCategoryModal_{{ $serviceCategory->id }}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-sm">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="myLargeModalLabel">Update {{ $serviceCategory->name }}</h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="modal-body mt-4">
       <form action="{{ route('service_category_update',$serviceCategory->id) }}" method="POST">
           @csrf
           <div class="form-group">
               <input name="name" type="text" class="form-control mb-2 col" value="{{ $serviceCategory->name }}" placeholder="Service" required>
            <button type="submit" value="submit" class="btn btn-primary">
                <i class="fas fa-save">&nbsp;</i> Update
            </button>
            </div>
       </form>
    </div>
  </div>
</div>
</div>
@endforeach
