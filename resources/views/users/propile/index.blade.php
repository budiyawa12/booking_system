@extends('users.master_layout')

@section('title','Propile')

@section('content')
    
<div class="container">
    <!-- User Information-->
    <div class="card user-info-card mb-3" style="top: 12px">
        <div class="card-body d-flex align-items-center gap-2">
            <div class="user-profile">
                <img src="{{ (!empty(Auth::user()->image)) ? url('uploads/users/'.Auth::user()->image) : url('uploads/no_image.jpg') }}" alt="profile">
            </div>
            <div class="user-info">
                <div class="d-flex align-items-center">
                <h5 class="mb-1">{{ $profileData->name }}</h5>
                </div>
                <p class="mb-0">
                    @if ($profileData->status == 1)
                        <span class="badge bg-success">Resident</span>
                    @else
                        <span class="badge bg-secondary">Public</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
    <!-- User Meta Data-->
    <div class="card user-data-card">
        <div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ route('update.propile') }}">
            @csrf
            @method('PUT')
            <div class="form-group row mb-2 align-items-center">
                <label class="form-label" for="fullname">Name</label>
                <div class="col-sm-8">
                    <input class="form-control" id="name" name="name" type="text" value="{{ $profileData->name }}" placeholder="Full Name" required>
                </div>
            </div>
            <div class="form-group row mb-2 align-items-center">
                <label class="form-label" for="email">Email</label>
                <div class="col-sm-8">
                    <input class="form-control" id="email" name="email" type="email" value="{{ $profileData->email }}" placeholder="Email Address" required>
                </div>
            </div>
            <div class="form-group row mb-2 align-items-center">
                <label class="form-label" for="portfolio">Phone</label>
                <div class="col-sm-8">
                    <input class="form-control" id="phone" name="phone" type="text" value="{{ $profileData->phone }}" placeholder="Phone" required>
                </div>
                
            </div>
            <div class="form-group mb-2 align-items-center">
                <label for="address" class="col-sm-4 col-form-label">Address</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" id="address" name="address" 
                        value="{{ $profileData->address }}" placeholder="Address" required>
                </div>
            </div>
            <div class="mb-3">
               <input class="form-control" type="file" name="image"> 
            </div>
            
            <button class="btn btn-success w-100" value="Update" type="submit">Update Now</button>
        </form>
        </div>
    </div>
</div>

@endsection