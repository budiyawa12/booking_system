@extends('users.master_layout')

@section('title','Create Booking')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    
<div class="card user-info-card">
    <div class="card card-header flex align-items-center py-2 mt-3"> 
        <h5 class="mb-1">Create Booking</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('user.booking.store') }}">
            @csrf
            @php
                $today = \Carbon\Carbon::today()->toDateString();
                $tomorrow = \Carbon\Carbon::tomorrow()->toDateString();
            @endphp

            <div class="form-group mb-3">
                <label class="form-label" for="fullname">Date</label>
                <input class="form-control" id="date" name="date" type="date" value="{{ old('date', $today) }}" min="{{ $today }}" max="{{ $tomorrow }}" required>
            </div>
            <div class="form-group mb-3">
                <label class="form-label" >Time Slot</label>
                <select name="time_slot_id[]" id="time_slot_id" class="form-select booking-timeslot" multiple required>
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
                <small id="slot-warning" class="text-danger d-none"></small>
            </div>
            {{-- <div class="form-group mb-3">
                <label class="form-label">Price</label>
                <input class="form-control price-input" name="price" type="text" readonly>
            </div> --}}

            <button class="btn btn-success w-100" type="submit">Booking Now</button>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
    const userStatus = parseInt(@json(auth()->user()->status)); 
    // 1 = penghuni, 0 = umum

    const selects = document.querySelectorAll(".booking-timeslot");
    const priceInput = document.querySelector(".price-input");

    selects.forEach(select => {
        select.addEventListener("change", function () {
            let total = 0;

            Array.from(select.selectedOptions).forEach(option => {
                const startTime = option.dataset.start || "00:00:00";
                const endTime   = option.dataset.end   || "00:00:00";

                const priceResident = parseInt(option.dataset.priceResident || 0);
                const pricePublic   = parseInt(option.dataset.pricePublic   || 0);

                console.log("Selected slot:", option.textContent.trim());
                console.log("Start:", startTime, "End:", endTime);
                console.log("Price Resident:", priceResident, "Price Public:", pricePublic);

                if (userStatus === 1) {
                    // Penghuni
                    if (startTime >= "18:00:00" && endTime <= "21:00:00") {
                        total += priceResident;
                        console.log("→ Dihitung (penghuni jam 18–21) =", priceResident);
                    } else {
                        total += 0; // Gratis di luar 18–21
                        console.log("→ Gratis (penghuni di luar jam 18–21)");
                    }
                } else {
                    // Public / umum
                    total += pricePublic;
                    console.log("→ Dihitung (public) =", pricePublic);
                }
            });

            console.log("Total sementara:", total);
            priceInput.value = "Rp " + total.toLocaleString("id-ID");
        });
    });
    });
</script>

<!-- JS Choices.js -->
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
{{-- <script>
    document.addEventListener('DOMContentLoaded', function () {
        const element = document.getElementById('time_slot_id');
        new Choices(element, {
            removeItemButton: true,
            placeholderValue: 'Select Slot, Max 2 slot',
            searchPlaceholderValue: 'Search slot...',
            shouldSort: false
            //maxItemCount: 2 // 👉 batasi hanya 2 pilihan
        });
    });
</script> --}}

{{-- <script>
    document.addEventListener('DOMContentLoaded', function () {
        const element = document.getElementById('time_slot_id');
        const warning = document.getElementById('slot-warning');

        const choices = new Choices(element, {
            removeItemButton: true,
            placeholderValue: 'Select Time Slot, max 2',
            searchPlaceholderValue: 'Search slot...',
            shouldSort: false,
        });

        // Cek saat item ditambah atau dihapus
        element.addEventListener('addItem', checkSlots);
        element.addEventListener('removeItem', checkSlots);

        function checkSlots() {
            const selected = choices.getValue(true);

            if (selected.length > 2) {
                // Batasi hanya 2
                choices.removeActiveItems();
                choices.setChoiceByValue(selected.slice(0, 2));

                // Tampilkan warning
                warning.classList.remove('d-none');
            } else {
                // Sembunyikan warning kalau sudah ≤ 2
                warning.classList.add('d-none');
            }
        }
    });
</script> --}}

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dateInput = document.getElementById('date');
        const element = document.getElementById('time_slot_id');
        const warning = document.getElementById('slot-warning');

        const choices = new Choices(element, {
            removeItemButton: true,
            placeholderValue: 'Select Time Slot, Max 2 Slot',
            searchPlaceholderValue: 'Search slot...',
            shouldSort: false,
        });

        // Cek maksimal 2 slot
        element.addEventListener('addItem', checkSlots);
        element.addEventListener('removeItem', checkSlots);

        function checkSlots() {
            const selected = choices.getValue(true);
            if (selected.length > 2) {
                // Batasi hanya 2
                choices.removeActiveItems();
                choices.setChoiceByValue(selected.slice(0, 2));
                warning.textContent = "Maksimal 2 slot yang bisa dipilih.";
                warning.classList.remove('d-none');
            } else {
                warning.textContent = "";
                warning.classList.add('d-none');
            }
        }

        // AJAX: update slot berdasarkan tanggal
        dateInput.addEventListener('change', function () {
            const date = dateInput.value;
            if (!date) return;

            fetch(`/booked-slots?date=${date}`)
                .then(res => res.json())
                .then(bookedSlots => {
                    // Ambil semua pilihan
                    const allOptions = Array.from(element.options).map(opt => ({
                        value: opt.value,
                        label: opt.textContent.replace(" (Sudah dibooking)", ""),
                        disabled: false
                    }));

                    // Tandai slot yang sudah dibooking
                    allOptions.forEach(opt => {
                        if (bookedSlots.includes(parseInt(opt.value))) {
                            opt.disabled = true;
                            opt.label += " (Sudah dibooking)";
                        }
                    });

                    // Reset & render ulang Choices dengan opsi baru
                    choices.clearChoices();
                    choices.setChoices(allOptions, 'value', 'label', true);

                    if (bookedSlots.length > 0) {
                        warning.textContent = "*Beberapa slot sudah dibooking dan tidak bisa dipilih.";
                        warning.classList.remove("d-none");
                    } else {
                        warning.textContent = "";
                        warning.classList.add("d-none");
                    }
                })
                .catch(err => console.error(err));
        });

        // Trigger saat halaman pertama kali load (default tanggal hari ini misalnya)
        if (dateInput.value) {
            dateInput.dispatchEvent(new Event('change'));
        }
    });
</script>


@endsection