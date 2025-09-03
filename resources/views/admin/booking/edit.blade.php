@extends('admin.master_layout')
@section('title', 'Booking')

@section('content')
{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" /> --}}
<style>
    .slot-alert {
    background-color: #ffe5e5;   /* merah muda */
    color: #b30000;             /* teks merah gelap */
    border: 1px solid #ffcccc;  /* border soft */
    border-radius: 8px;
    font-weight: 600;
    padding: 12px 16px;
    font-size: 15px;
}

</style>

<div class="page-content">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="">Booking</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Booking</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h6 class="card-title">Edit Booking</h6>

                    <form class="forms-sample" method="POST" action="{{ route('booking.update', $booking->id) }}">
                        {{ csrf_field() }}
                        @method('PUT')

                        {{-- Error khusus slot --}}
                        @if ($errors->has('time_slot_id'))
                            <div class="alert slot-alert alert-dismissible fade show d-flex align-items-center" role="alert">
                                <span class="me-2">🚫</span>
                                <div>
                                    <strong>Slot yang Anda pilih sudah di booking....!!</strong><br>
                                    Silakan pilih slot waktu yang lain.
                                </div>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Customer</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="{{ $booking->user->name ?? '-' }}" readonly>
                                <input type="hidden" name="user_id" value="{{ $booking->user_id }}">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Tanggal Booking</label>
                            <div class="col-sm-9">
                                <input type="date" name="date" class="form-control" value="{{ $booking->date ? $booking->date->format('Y-m-d') : '' }}" required>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Slot Booking</label>
                            <div class="col-sm-9">
                                <select name="time_slot_id[]" id="times_id" class="form-control js-example-basic-multiple bg-transparent" multiple style="height: 290px" required>
                                    @foreach ($timeSlots as $slot)
                                        <option value="{{ $slot->id }}"
                                            {{ $booking->timeSlots->contains('id', $slot->id) ? 'selected' : '' }}>
                                            {{ $slot->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small style="color: yellowgreen">* Tambah slot (hold CTR + klik tombol kiri mouse)</small>                        
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Harga</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="price" value="{{ 'Rp' . number_format($booking->price, 0, ',', '.') }}" readonly>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Status</label>
                            <div class="col-sm-9">
                                <select name="status" class="form-control">
                                    <option {{ $booking->status == 'booked' ? 'selected' : ''}} value="booked">Booked</option>
                                    <option {{ $booking->status == 'pending' ? 'selected' : ''}} value="pending">Pending</option>
                                </select>
                                <small style="color: yellowgreen">* Ganti status jika sudah ada pembayaran</small>
                            </div>
                            
                        </div>
                        
                        <button type="submit" class="btn btn-primary me-2">Update</button>
                        <a href="{{ route('booking.manage') }}" class="btn btn-secondary">Back</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS Choices.js -->
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
{{-- <script>
    document.addEventListener('DOMContentLoaded', function () {
        const element = document.getElementById('times_id');
        new Choices(element, {
            removeItemButton: true,
            placeholderValue: 'Select Time Slot, max 2',
            searchPlaceholderValue: 'Search slot...',
            shouldSort: false
        });
    });
</script> --}}

@endsection