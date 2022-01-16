@extends('layouts.main')

@section('title', 'Job Card Lists | Top Gear Auto Service BD Ltd')

@section('content')

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Job Card Lists</h4>
                        <div class="card-header-action">
                           <a class="btn btn-primary" href="{{ route('job_create') }}">
                                <i class="fas fa-plus">&nbsp;</i> Create Job Card
                            </a>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                {{-- <table id="table_id" class="display" style="width:100%"> --}}

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Job Card No</th>
                                        <th>Customer</th>
                                        <th>Vehicle</th>
                                        <th>Nature</th>
                                        {{-- <th>Notes</th> --}}
                                        <th>In Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $job)
                                    <tr>
                                        <td>{{ $job->id }}</td>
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
                                        <td>
                                            @foreach (json_decode($job->job_nature_id) as $nature_id)
                                                @php
                                                    $job_nature = \App\Models\JobNature::where('id',$nature_id->job_nature_id) ->first();
                                                    echo '<span class="badge badge-secondary" style="margin-bottom:5px;">'.$job_nature->name.'</span>'."<br/>";
                                                @endphp
                                            @endforeach
                                        </td>
                                        {{-- <td>
                                        @foreach (json_decode($job->note_id) as $note)
                                               @php
                                                $notes = \App\Models\Note::where('id',$note->note_id)->where('category_id',1)->first();

                                                echo '<span class="badge badge-secondary" style="margin-bottom:5px;">'.$notes->note.'</span>'."<br/>";
                                            @endphp
                                        @endforeach
                                        </td> --}}
                                        <td>{{ $job->intime }}</td>
                                        <td>
                                            <a href="{{ route('job_print',$job->id) }}" class="btn btn-primary"><i class="fas fa-file">&nbsp;</i>Print</a>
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


