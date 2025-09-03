@extends('users.master_layout')

@section('title','Payment')

@section('content')

<div class="container">
    <div class="card" style="top: 12px">
        <div class="card-header">
            <h5>Payment for Booking</h5>
        </div>
        <div class="card-body">
            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($booking->date)->translatedFormat('l, d-m-Y') }}</p>
            <p><strong>Time Slots:</strong>
                @foreach ($booking->timeSlots as $slot)
                    <span class="badge bg-success">{{ $slot->name }}</span>
                @endforeach
            </p>
            <p><strong>Total Payment:</strong> Rp{{ number_format($booking->price, 0, ',', '.') }}</p>
            <p><strong>Bank Account:</strong> BCA 1234567890 <br/> a/n Pengelola Apartemen</p>
            <p><strong>Bank Account:</strong> Mandiri 1234567890 <br/> a/n Pengelola Apartemen</p>
            <div class="container mt-4 mb-4">
                <p>Scan QR ini untuk transfer ke rekening:</p>

                @php
                    // Bisa diganti string sesuai akun QRIS / BI-FAST
                    $qrisString = '00020101021126680012ID.CO.QRIS.WWW01189360091700122840216303480303UMI5204581253033605802ID5913NAMA MERCHANT6009JAKARTA6105123406304A13C';
                @endphp

                <div id="qr-container">
                    {!! QrCode::size(250)->generate($qrisString) !!}
                </div>

                <button class="btn btn-primary mt-2" id="download-qr">Download QRIS</button>
            </div>
            @if ($booking->payment)
                <div class="mb-3">
                    <p>Uploaded Payment:</p>
                    <img src="{{ asset('uploads/payments/'.$booking->payment) }}" alt="Payment Proof" class="img-fluid rounded" style="max-height: 200px;">
                </div>
            @endif

            <form action="{{ route('user.payment.store', $booking->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="payment" class="form-label">Upload / Replace Proof of Payment</label>
                    <input type="file" class="form-control" name="payment" id="payment">
                </div>
                <button type="submit" class="btn btn-success">Submit Payment</button>
                <a href="{{ route('user.booking') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('download-qr').addEventListener('click', function() {
    const svg = document.querySelector('#qr-container svg');
    const serializer = new XMLSerializer();
    const svgString = serializer.serializeToString(svg);

    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    const img = new Image();

    img.onload = function() {
        canvas.width = img.width;
        canvas.height = img.height;
        ctx.drawImage(img, 0, 0);
        const pngFile = canvas.toDataURL('image/png');

        const a = document.createElement('a');
        a.href = pngFile;
        a.download = 'qris.png';
        a.click();
    };

    img.src = 'data:image/svg+xml;base64,' + btoa(svgString);
});
</script>

@endsection
