@extends('users.master_layout')

@section('title','booking')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <div class="container">
        <div class="card card-header flex align-items-center py-2" style="top: 12px"> 
            <h5>History</h5>
        </div>
        <div class="row mt-3 g-3">
            <!-- Single Top Product Card-->
            @foreach ($bookings as $booking)        
            <div class="col-12 col-sm-12">
              <div class="card">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h7>{{ \Carbon\Carbon::parse($booking->date)->translatedFormat('l, d-m-y') }}</h7>
                        @if($booking->status == 'pending')
                            <span class="badge bg-info py-2">Pending</span>
                        @else
                            <span class="badge bg-primary py-2">booked</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label">Jam:</label>
                        <div>
                            @foreach ($booking->timeSlots as $slot)
                                <span class="badge bg-success py-2">{{ $slot->name }}</span>
                            @endforeach
                        </div>   
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="form-label">Biaya:</label>
                        <div>  
                            <span class="badge bg-info py-2">Rp. {{ number_format($booking->price, 0, ',', '.') }}</span>
                        </div>   
                    </div>
                    <hr>
                    <div class="actions">
                        {{-- Tombol payment hanya muncul kalau ada harga dan status masih pending --}}
                        @if ($booking->price > 0 && $booking->status === 'pending')
                            <a href="{{ route('user.booking.payment', $booking->id) }}" class="btn btn-secondary btn-sm">Payment</a>
                        @endif

                        {{-- Tombol delete hanya muncul kalau status masih pending --}}
                        @if ($booking->status === 'pending')
                            <a id="delete" class="btn btn-danger btn-sm" href="{{ route('user.booking.delete', $booking->id) }}">Delete</a>
                        @endif
                        
                    </div>
                </div>
              </div>
            </div>
            @endforeach
        </div>
    </div>


@endsection


        

        
