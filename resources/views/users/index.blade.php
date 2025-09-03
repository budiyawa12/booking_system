@extends('users.master_layout')

@section('title','User')

@section('content')

  <!-- Hero Slides-->
  <div class="owl-carousel-one owl-carousel">
        <!-- Single Hero Slide-->
        <div class="single-hero-slide bg-overlay" style="background-image: url('{{ asset('uploads/boulevard.jpg') }}')">
          <div class="slide-content h-100 d-flex align-items-center text-center">
            <div class="container">
              {{-- <h4 class="text-white mb-1" data-animation="fadeInUp" data-delay="100ms" data-wow-duration="500ms">Build with Bootstrap 5</h4> --}}
              {{-- <p class="text-white mb-4" data-animation="fadeInUp" data-delay="400ms" data-wow-duration="500ms">Build fast, responsive sites with Bootstrap.</p><a class="btn btn-creative btn-warning" href="#" data-animation="fadeInUp" data-delay="800ms" data-wow-duration="500ms">Buy Now</a> --}}
            </div>
          </div>
        </div>
        <!-- Single Hero Slide-->
        <div class="single-hero-slide bg-overlay" style="background-image: url('{{ asset('uploads/boulevard.jpg') }}')">
          <div class="slide-content h-100 d-flex align-items-center text-center">
            <div class="container">
              {{-- <h4 class="text-white mb-1" data-animation="fadeInUp" data-delay="100ms" data-wow-duration="1000ms">PWA ready</h4> --}}
              {{-- <p class="text-white mb-4" data-animation="fadeInUp" data-delay="400ms" data-wow-duration="1000ms">Make your website feel more like a native app.</p><a class="btn btn-creative btn-warning" href="#" data-animation="fadeInUp" data-delay="800ms" data-wow-duration="500ms">Buy Now</a> --}}
            </div>
          </div>
        </div>
        <!-- Single Hero Slide-->
        <div class="single-hero-slide bg-overlay" style="background-image: url('{{ asset('uploads/boulevard.jpg') }}')">
          <div class="slide-content h-100 d-flex align-items-center text-center">
            <div class="container">
              {{-- <h4 class="text-white mb-1" data-animation="fadeInUp" data-delay="100ms" data-wow-duration="1000ms">Unique elements &amp; pages</h4> --}}
              {{-- <p class="text-white mb-4" data-animation="fadeInUp" data-delay="400ms" data-wow-duration="1000ms">Create your website in minutes, not weeks.</p><a class="btn btn-creative btn-warning" href="#" data-animation="fadeInUp" data-delay="800ms" data-wow-duration="500ms">Buy Now</a> --}}
            </div>
          </div>
        </div>
  </div>

  <div class="py-4">
    <div class="container direction-rtl">
      <div class="row g-3">
        <div class="col-4">
          <div class="feature-card text-center">
            <a href="{{ route('user.booking.create') }}" class="text-decoration-none">
              <div class="card shadow mx-auto">
                  <img src="{{ asset('uploads/tennis.svg') }}" alt="">
              </div>
            </a>
            <p class="mb-0">+ Booking</p>
          </div>
        </div>
        <div class="col-4">
          <div class="feature-card mx-auto text-center">
            <a href="{{ route('user.booking') }}" class="text-decoration-none">
              <div class="card shadow mx-auto">
                  <img src="{{ asset('uploads/list.svg') }}" alt="">
              </div>
            </a>
            <p class="mb-0">History</p>
          </div>
        </div>
        <div class="col-4">
          <div class="feature-card mx-auto text-center">
            <a href="{{ route('user.booking.list') }}" class="text-decoration-none">
              <div class="card shadow mx-auto">
                  <img src="{{ asset('uploads/date.svg') }}" alt="">
              </div>
            </a>
            <p class="mb-0">Booking List </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
      <div class="col-12">
        <div class="card bg-primary mb-3 shadow-sm bg-gradient direction-rtl">
          <div class="card-body">
            <h8 class="text-white mb-2">Syarat & Ketentuan</h8>
            <p class="text-white mb-3 fw-light" style="font-size: 0.6rem">
              1. Lapangan tenis adalah fasilitas bersama bagi penghuni office dan apartemen.<br/>
              2. Lapangan tenis dapat diperuntukan untuk pemakaian komersial.<br/>
              3. Tarif sewa bagi Penghuni hanya berlaku mulai jam 18:00 - selesai, yaitu Rp.50.000/jam.<br/>
              4. Tarif sewa bagi Umum sebesar Rp.250.000/jam.<br/>    
              5. Maksimum durasi booking adalah 2 jam.<br/>
              6. Akan dikenakan tarif sewa Umum jika penghuni yang booking TIDAK ikut dalam permainan kelompoknya.<br/> 
              7. Penghuni akan di blacklist jika ditemukan menyalahgunakan sewa lapangan untuk kepentingan pribadi.
            </p>
            <a class="btn btn-info rounded-lg" href="{{ route('user.booking.list') }}" style="font-size: 0.8rem">List Booking</a>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection