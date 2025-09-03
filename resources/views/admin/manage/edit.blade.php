@extends('admin.master_layout')
@section('title', 'Manage')

@section('content')
    
<div class="page-content">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
    
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">User</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-5 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h6 class="card-title mb-3">Edit User</h6>

                    <form class="forms-sample" method="POST" action="{{ route('user.update',$user->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <img class="thumbnail rounded-circle mt-3" style="width:100px;height:100px" 
                                src="{{ (!empty($user->image)) ? url('uploads/users/'.$user->image) : url('uploads/no_image.jpg') }}" 
                                alt="profile">
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Name</label>
                            <div class="col-sm-9">
                                <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Telphone</label>
                            <div class="col-sm-9">
                                <input type="text" name="phone" value="{{ $user->phone }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Address</label>
                            <div class="col-sm-9">
                                <input type="text" name="address" value="{{ $user->address }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Role</label>
                            <div class="col-sm-9">
                                 <select name="role" class="form-control" required >
                                    <option value="0" {{ $user->role == 0 ? 'selected' : '' }}>Admin</option>
                                    <option value="1" {{ $user->role == 1 ? 'selected' : '' }}>User</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Status</label>
                            <div class="col-sm-9">
                                <select name="status" class="form-control" required>
                                    <option selected disabled>Change Status</option>
                                    <option value="1" {{ $user->status == 1 ? 'selected' : '' }}>Resident</option>
                                    <option value="0" {{ $user->status == 0 ? 'selected' : '' }}>Public</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Register</label>
                            <div class="col-sm-9">
                                 <input type="text" value="{{ date('d-m-y', strtotime($user->created_at)) }}" class="form-control" readonly>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary me-2">Update</button>
                        <a href="{{ route('user.manage') }}" class="btn btn-secondary">Back</a>
                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection