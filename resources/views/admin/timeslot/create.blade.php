@extends('admin.master_layout')
@section('title', 'TimeSlot')

@section('content')

<div class="page-content">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
    
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="">Time Slot</a></li>
            <li class="breadcrumb-item active" aria-current="page">Create Slot</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h6 class="card-title">Create Booking</h6>

                    <form class="forms-sample" method="POST" action="{{ route('time-slots.store') }}">
                        {{ csrf_field() }}

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Jam Awal</label>
                            <div class="col-sm-9">
                                <input type="time" name="start_time" id="startTime" class="form-control" placeholder="Enter Date" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Jam Akhir</label>
                            <div class="col-sm-9">
                                <input type="time" name="end_time" id="endTime" class="form-control" placeholder="Enter Date" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Harga penghuni</label>
                            <div class="col-sm-9">
                                <input type="text" name="price_resident" class="form-control" placeholder="Enter Price" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Harga Umum</label>
                            <div class="col-sm-9">
                                <input type="text" name="price_public" class="form-control" placeholder="Enter Price" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary me-2">Submit</button>
                        <a href="{{ route('time-slots.index') }}" class="btn btn-secondary">Back</a>
                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection