@extends('layouts.main')

@section('title', 'Note Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Note Lists</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                            data-target="#CreateNoteModal"><i class="fas fa-plus">&nbsp;</i> Create
                            </button>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Category Name</th>
                                        <th>Description</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($notes as $note)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        @if ($note->category_id == 1)
                                            <td> Job Card </td>
                                        @elseif ($note->category_id == 2)
                                            <td> Quotation </td>
                                        @endif

                                        <td>{{ $note->note }}</td>

                                        <td>
                                            <button type="button" class="btn btn-success" data-toggle="modal"
                                            data-target="#EditNoteModal_{{ $note->id }}"><i class="far fa-edit"></i>
                                            </button>
                                            <a href="{{ route('note_delete',$note->id) }}" class="btn btn-danger"><i class="fas fa-trash">&nbsp;</i></a>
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
 @include('modals.note_create')
{{-- Edit Modal --}}
@foreach ($notes as $note)
<div class="modal fade " id="EditNoteModal_{{ $note->id }}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Update {{ $note->note }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-4">
           <form action="{{ route('note_create') }}" method="POST">
               @csrf
            <div class="form-row">
                <div class="form-group col">
                    <select name="category_id" class="form-control col" required>
                        <option selected disabled value="">Select Category</option>
                            <option value="1" {{ $note->category_id == "1" ? "selected" : ""}}>Job Card</option>
                            <option value="2" {{ $note->category_id == "2" ? "selected" : "" }}>Quotation</option>
                    </select>
                </div>

                <input name="note" type="text" class="form-control mb-2 ml-2 col" value="{{ $note->note }}" placeholder="Note" required>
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
