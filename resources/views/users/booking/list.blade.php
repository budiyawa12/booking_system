@extends('users.master_layout')

@section('title','BookingList')

@section('content')

<div class="container">
    
        <div class="card card-header flex align-items-center py-2" style="top: 12px"> 
            <h5>Booking List</h5> 
        </div>
        
        <div class="row mt-3 g-3">
            <!-- Single Top Product Card-->
            @foreach ($bookings as $booking)        
            <div class="col-12 col-sm-12">
              <div class="card">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between">
                        <h6>{{ \Carbon\Carbon::parse($booking->date)->translatedFormat('l, d-m-y') }}</h6>
                        @if($booking->status == 'booked')
                            <span class="badge bg-primary py-2">Booked</span>
                        @else
                            <span class="badge bg-info py-2">Pending</span>
                        @endif
                    </div>
                    
                    <div class="d-flex align-items-center">
                        <label class="form-label">Customer:</label>&nbsp;&nbsp;
                        <label class="form-label">{{ $booking->user->name }}</label>
                    </div>
                    <div class="d-flex align-items-center">
                        <label class="form-label">Jam:</label>&nbsp;&nbsp;
                        <div>
                            @foreach ($booking->timeSlots as $slot)
                                <button class="btn btn-success btn-sm text-white" disabled>{{ $slot->name }}</button>
                            @endforeach
                        </div>   
                    </div>

                    <div class="actions">
                        {{-- <a class="btn btn-danger btn-sm" href="{{ route('user.booking.delete', $booking->id) }}">Delete</a> --}}
                    </div>
                </div>
              </div>
            </div>
            @endforeach
        </div>
    </div>

@endsection