@extends('layouts.main')

@section('title', 'Job Nature Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Job Nature Lists</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                            data-target=".JobNatureCreateModal"><i class="fas fa-plus">&nbsp;</i> Create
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
                                        <th class="col-2">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($jobNatures as $jobNature)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $jobNature->name }}</td>
                                        <td>
                                            <button type="button" class="btn btn-success" data-toggle="modal"
                                            data-target="#EditJobNatureModal_{{ $jobNature->id }}"><i class="far fa-edit"></i>
                                            </button>
                                            <a href="{{ route('job_nature_delete',$jobNature->id) }}" class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i>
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
@include('modals.job_nature_create')


{{-- Edit Modal --}}
@foreach ($jobNatures as $jobNature)
<div class="modal fade" id="EditJobNatureModal_{{ $jobNature->id }}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-sm">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="myLargeModalLabel">Update {{ $jobNature->name }}</h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="modal-body mt-4">
       <form action="{{ route('job_nature_update',$jobNature->id) }}" method="POST">
           @csrf
           <div class="form-group">
               <input name="name" type="text" class="form-control mb-2 col" value="{{ $jobNature->name }}" placeholder="Nature Type" required>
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
