@extends('admin.master_layout')
@section('title','Booking')

@section('content')

<div class="page-content">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
    
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="">Booking</a></li>
            <li class="breadcrumb-item active" aria-current="page">Create Booking</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h6 class="card-title">Create Booking</h6>

                    <form class="forms-sample" method="POST" action="{{ route('booking.store') }}">
                        {{ csrf_field() }}

                        {{-- Global Error --}}
                        {{-- @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif --}}
                        
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Customer</label>
                            <div class="col-sm-9">
                                <select name="User_id" id="User_id" class="js-example-basic-single form-select" data-width="100%" required>
                                    <option disabled selected>Pilih Customer</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} -- {{ $user->address }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        @php
                            $today = \Carbon\Carbon::today()->toDateString();
                            $tomorrow = \Carbon\Carbon::tomorrow()->toDateString();
                        @endphp

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Date</label>
                            <div class="col-sm-9">
                                <input class="form-control" id="date" name="date" type="date" value="{{ old('date', $today) }}" min="{{ $today }}" max="{{ $tomorrow }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Jam Booking</label>
                            <div class="col-sm-9">
                                <select name="time_slot_id[]" id="time_slot_id" class="form-control js-example-basic-multiple" multiple required
                                style="height: 310px">
                                    @foreach ($timeSlots as $item)
                                        <option value="{{ $item->id }}"
                                                data-price-public="{{ $item->price_public }}" 
                                                data-price-resident="{{ $item->price_resident }}"
                                                data-start="{{ $item->start_time }}"
                                                data-end="{{ $item->end_time }}">
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small style="color: yellowgreen">* Tambah slot (hold CTR + klik tombol kiri mouse)</small> 
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Harga</label>
                            <div class="col-sm-9">
                                <input type="text" name="price" id="price" class="form-control" placeholder="Auto" readonly required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary me-2">Booking</button>
                        <a href="{{ route('booking.manage') }}" class="btn btn-secondary">Back</a>
                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

{{-- <script>
    document.addEventListener('DOMContentLoaded', function () {
        const userSelect = document.getElementById('User_id');
        const timeSelect = document.getElementById('time_slot_id');
        const priceInput = document.getElementById('price');

        let users = @json($users); // semua data user dari backend, termasuk status

        function updatePrice() {
            const selectedUserId = parseInt(userSelect.value);
            if (!selectedUserId) return;

            const user = users.find(u => u.id === selectedUserId);
            const userStatus = parseInt(user.status); // 1 = resident, 0 = public

            let total = 0;

            Array.from(timeSelect.selectedOptions).forEach(option => {
                const startTime = option.dataset.start || '00:00:00';
                const priceResident = parseInt(option.dataset.priceResident || 0);
                const pricePublic = parseInt(option.dataset.pricePublic || 0);

                if (userStatus === 1) { // resident
                    if (startTime >= '18:00' && startTime < '21:00') {
                        total += priceResident;
                    } else {
                        total += 0; // gratis di luar jam 18–21
                    }
                } else { // public
                    total += pricePublic;
                }
            });

            priceInput.value = "Rp " + total.toLocaleString("id-ID");
        }

        userSelect.addEventListener('change', updatePrice);
        timeSelect.addEventListener('change', updatePrice);
    });
</script> --}}

<script>
document.addEventListener('DOMContentLoaded', function () {
    const userSelect = document.getElementById('User_id');
    const dateInput = document.getElementById('date');
    const timeSelect = document.getElementById('time_slot_id');
    const priceInput = document.getElementById('price');
    let users = @json($users);

    function updatePrice() {
        const selectedUserId = parseInt(userSelect.value);
        if (!selectedUserId) return;

        const user = users.find(u => u.id === selectedUserId);
        const userStatus = parseInt(user.status); // 1 = resident, 0 = public

        let total = 0;

        Array.from(timeSelect.selectedOptions).forEach(option => {
            const startTime = option.dataset.start || '00:00:00';
            const priceResident = parseInt(option.dataset.priceResident || 0);
            const pricePublic = parseInt(option.dataset.pricePublic || 0);

            if (userStatus === 1) { // resident
                if (startTime >= '18:00' && startTime < '21:00') {
                    total += priceResident;
                }
            } else { // public
                total += pricePublic;
            }
        });

        priceInput.value = "Rp " + total.toLocaleString("id-ID");
    }

    async function loadUnavailableSlots() {
        const date = dateInput.value;
        if (!date) return;

        try {
            const response = await fetch("{{ route('booking.unavailableSlots') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ date: date })
            });

            const result = await response.json();
            const unavailable = result.unavailable || [];

            // Reset semua option jadi enabled
            Array.from(timeSelect.options).forEach(opt => {
                opt.disabled = false;
                opt.classList.remove("text-muted");
                // hapus tulisan "(Booked)" kalau ada
                opt.text = opt.text.replace(" (Booked)", "");
            });

            // Tandai slot yang penuh
            unavailable.forEach(slotId => {
                const opt = timeSelect.querySelector(`option[value="${slotId}"]`);
                if (opt) {
                    opt.disabled = true;
                    opt.classList.add("text-muted");
                    if (!opt.text.includes("(Booked)")) {
                        opt.text += " (Booked)";
                    }
                }
            });

        } catch (error) {
            console.error("Error ambil slot:", error);
        }
    }

    userSelect.addEventListener('change', updatePrice);
    timeSelect.addEventListener('change', updatePrice);
    dateInput.addEventListener('change', loadUnavailableSlots);
});
</script>



@endsection