@extends('layouts.main')

@section('title', 'Profile')

@section('content')
<div class="row">
    <div class="col-6 col-md-6 col-lg-6">
        <div class="card author-box">
            <div class="card-body">
                <div class="author-box-center">
                    @php
                        $user = Auth::user();
                    @endphp
                    <img alt="image" src="{{ !empty($user->avatar) ? asset('upload/user_images/'.$user->avatar) : asset('upload/avatar.png') }}" class="rounded-circle author-box-picture">
                    <div class="clearfix"></div><br>
                    <div class="author-box-name">
                        <span style="color: #6777ef">{{ $user->name }}</span>
                        {{-- <a href="#">{{ $user->name }}</a> --}}
                    </div><br>
                    <div>
                        <p class="clearfix">
                            <span class="float-left">Phone</span>
                            <span class="float-right text-muted">{{ $user->phone }}</span>
                        </p>
                        <p class="clearfix">
                            <span class="float-left">E-Mail</span>
                            <span class="float-right text-muted">{{ $user->email }}</span>
                        </p>
                        <p class="clearfix">
                            <span class="float-left">Join</span>
                            <span class="float-right text-muted">{{ date('d-M-Y',strtotime($user->created_at)) }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-6 col-lg-6">
        <div class="card">
            <form method="post" action="{{ route('profile_update') }}" class="needs-validation" enctype="multipart/form-data">
                @csrf

                <div class="card-header">
                  <h4>Edit Profile</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-md-6 col-12">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ Auth::user()->name }}" placeholder="Enter your name">

                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group col-md-6 col-12">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('name') is-invalid @enderror" name="email" value="{{ Auth::user()->email }}" placeholder="Enter your e-mail">

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-6 col-12">
                            <label>Phone</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ Auth::user()->phone }}" placeholder="Enter your phone">

                            @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group col-md-6 col-12">
                            <label>Image</label>
                            <input type="file" class="form-control @error('avatar') is-invalid @enderror" name="avatar">

                            @error('avatar')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer text-left">
                  <button class="btn btn-primary">Update profile</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
