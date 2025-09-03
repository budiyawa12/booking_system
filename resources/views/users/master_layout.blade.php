<!DOCTYPE html>
<html lang="en">
  
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="theme-color" content="#0134d4">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black">
        <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags-->
        <!-- Title-->
        <title>@yield('title')</title>
        <!-- Fonts-->
        <link rel="preconnect" href="https://fonts.gstatic.com/">
        <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
        
        <link rel="stylesheet" href="{{ asset('frontend/users/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/users/css/animate.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/users/css/owl.carousel.min.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/users/css/font-awesome.min.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/users/css/bootstrap-icons.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/users/css/magnific-popup.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/users/css/ion.rangeSlider.min.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/users/css/dataTables.bootstrap4.min.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/users/css/apexcharts.css') }}">
        <!-- Core Stylesheet-->
        <link rel="stylesheet" href="{{ asset('frontend/users/css/style.css') }}">
        <!-- Sweetalert -->
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css">
        <!-- Web App Manifest-->
        <link rel="manifest" href="manifest.json">
    </head>
  <body>
    <!-- Preloader-->
    {{-- @include('users.body.preloader') --}}
    
    <!-- Header Area-->
    @include('users.body.header')

    <!-- Dark mode switching-->
    <div class="dark-mode-switching">
      <div class="d-flex w-100 h-100 align-items-center justify-content-center">
        <div class="dark-mode-text text-center"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-moon" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M14.53 10.53a7 7 0 0 1-9.058-9.058A7.003 7.003 0 0 0 8 15a7.002 7.002 0 0 0 6.53-4.47z"/>
            </svg>
            <p class="mb-0">Switching to dark mode</p>
        </div>
        <div class="light-mode-text text-center"><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-brightness-high" viewBox="0 0 16 16">
            <path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
            </svg>
            <p class="mb-0">Switching to light mode</p>
        </div>
      </div>
    </div>
    
    <!-- Dark mode switching-->
    @include('users.body.mode')
    
    <!-- Side Navbar-->
    @include('users.body.sidenavbar')

    <div class="page-content-wrapper">
      @yield('content')
      <!-- Hero Slides-->
      {{-- <div class="owl-carousel-one owl-carousel">
        <!-- Single Hero Slide-->
        <div class="single-hero-slide bg-overlay" style="background-image: url('assets/img/bg-img/31.jpg')">
          <div class="slide-content h-100 d-flex align-items-center text-center">
            <div class="container">
              <h4 class="text-white mb-1" data-animation="fadeInUp" data-delay="100ms" data-wow-duration="500ms">Build with Bootstrap 5</h4>
              <p class="text-white mb-4" data-animation="fadeInUp" data-delay="400ms" data-wow-duration="500ms">Build fast, responsive sites with Bootstrap.</p><a class="btn btn-creative btn-warning" href="#" data-animation="fadeInUp" data-delay="800ms" data-wow-duration="500ms">Buy Now</a>
            </div>
          </div>
        </div>
        <!-- Single Hero Slide-->
        <div class="single-hero-slide bg-overlay" style="background-image: url('assets/img/bg-img/32.jpg')">
          <div class="slide-content h-100 d-flex align-items-center text-center">
            <div class="container">
              <h4 class="text-white mb-1" data-animation="fadeInUp" data-delay="100ms" data-wow-duration="1000ms">PWA ready</h4>
              <p class="text-white mb-4" data-animation="fadeInUp" data-delay="400ms" data-wow-duration="1000ms">Make your website feel more like a native app.</p><a class="btn btn-creative btn-warning" href="#" data-animation="fadeInUp" data-delay="800ms" data-wow-duration="500ms">Buy Now</a>
            </div>
          </div>
        </div>
        <!-- Single Hero Slide-->
        <div class="single-hero-slide bg-overlay" style="background-image: url('assets/img/bg-img/33.jpg')">
          <div class="slide-content h-100 d-flex align-items-center text-center">
            <div class="container">
              <h4 class="text-white mb-1" data-animation="fadeInUp" data-delay="100ms" data-wow-duration="1000ms">Unique elements &amp; pages</h4>
              <p class="text-white mb-4" data-animation="fadeInUp" data-delay="400ms" data-wow-duration="1000ms">Create your website in minutes, not weeks.</p><a class="btn btn-creative btn-warning" href="#" data-animation="fadeInUp" data-delay="800ms" data-wow-duration="500ms">Buy Now</a>
            </div>
          </div>
        </div>
        <!-- Single Hero Slide-->
        <div class="single-hero-slide bg-overlay" style="background-image: url('assets/img/bg-img/1.jpg')">
          <div class="slide-content h-100 d-flex align-items-center text-center">
            <div class="container">
              <h4 class="text-white mb-1" data-animation="fadeInUp" data-delay="100ms" data-wow-duration="1000ms">Dark &amp; rtl ready</h4>
              <p class="text-white mb-4" data-animation="fadeInUp" data-delay="400ms" data-wow-duration="1000ms">You can use Dark or RTL mode of your choice.</p><a class="btn btn-creative btn-warning" href="#" data-animation="fadeInUp" data-delay="800ms" data-wow-duration="500ms">Buy Now</a>
            </div>
          </div>
        </div>
      </div> --}}

      {{-- <div class="py-4">
        <div class="container direction-rtl">
          <div class="row g-3">
            <div class="col-3">
              <div class="feature-card text-center">
                <div class="card shadow mx-auto"><img src="assets/img/demo-img/bootstrap.png" alt=""></div>
                <p class="mb-0">Bootstrap 5</p>
              </div>
            </div>
            <div class="col-3">
              <div class="feature-card mx-auto text-center">
                <div class="card shadow mx-auto"><img src="assets/img/demo-img/pwa.png" alt=""></div>
                <p class="mb-0">PWA ready</p>
              </div>
            </div>
            <div class="col-3">
              <div class="feature-card mx-auto text-center">
                <div class="card shadow mx-auto"><img src="assets/img/demo-img/sass.png" alt=""></div>
                <p class="mb-0">Sass </p>
              </div>
            </div>
            <!-- <div class="col-3">
              <div class="feature-card mx-auto text-center">
                <div class="card shadow mx-auto"><img src="img/demo-img/pug.png" alt=""></div>
                <p class="mb-0">Pug</p>
              </div>
            </div> -->
            <!-- <div class="col-3">
              <div class="feature-card mx-auto text-center">
                <div class="card shadow mx-auto"><img src="img/demo-img/npm.png" alt=""></div>
                <p class="mb-0">npm</p>
              </div>
            </div> -->
            <!-- <div class="col-3">
              <div class="feature-card mx-auto text-center">
                <div class="card shadow mx-auto"><img src="img/demo-img/gulp.png" alt=""></div>
                <p class="mb-0">gulp.js</p>
              </div>
            </div> -->
            <!-- <div class="col-3">
              <div class="feature-card mx-auto text-center">
                <div class="card shadow mx-auto"><i class="bi bi-box-arrow-left text-primary"></i></div>
                <p class="mb-0">RTL ready</p>
              </div>
            </div> -->
            <div class="col-3">
              <div class="feature-card mx-auto text-center">
                <div class="card shadow mx-auto"><i class="bi bi-moon text-dark"></i></div>
                <p class="mb-0">Dark mode</p>
              </div>
            </div>
          </div>
        </div>
      </div> --}}

      <!-- <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="card bg-danger mb-3 shadow-sm bg-gradient direction-rtl">
              <div class="card-body">
                <h2 class="text-white">Reusable elements</h2>
                <p class="text-white mb-4">More than 220+ reusable modern design elements. Just copy the code and paste it on your desired page.</p><a class="btn btn-warning" href="elements.html">All elements</a>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="card bg-primary mb-3 shadow-sm bg-gradient direction-rtl">
              <div class="card-body">
                <h2 class="text-white">Ready pages</h2>
                <p class="text-white mb-4">Already designed more than 35+ pages for your needs. Such as - Authentication, Chats, eCommerce, Blog &amp; Miscellaneous pages.</p><a class="btn btn-info" href="pages.html">All pages</a>
              </div>
            </div>
          </div>
        </div>
      </div> -->
      <!-- <div class="container">
        <div class="card">
          <div class="card-body">
            <h2>Customer Review</h2>
            <div class="testimonial-slide owl-carousel testimonial-style3">
              
              <div class="single-testimonial-slide">
                <div class="text-content"><span class="d-inline-block badge bg-warning mb-2"><i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill"></i></span>
                  <h6 class="mb-2">The code looks clean, and the designs are excellent. I recommend.</h6><span class="d-block">Mrrickez, Themeforest</span>
                </div>
              </div>
              
              <div class="single-testimonial-slide">
                <div class="text-content"><span class="d-inline-block badge bg-warning mb-2"><i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill"></i></span>
                  <h6 class="mb-2">All complete, <br> great craft.</h6><span class="d-block">Mazatlumm, Themeforest</span>
                </div>
              </div>
              
              <div class="single-testimonial-slide">
                <div class="text-content"><span class="d-inline-block badge bg-warning mb-2"><i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill"></i></span>
                  <h6 class="mb-2">Awesome template! <br> Excellent support!</h6><span class="d-block">Vguntars, Themeforest</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> -->
      <!-- <div class="pb-3"></div> -->
    </div>

    <!-- Footer Nav-->
    @include('users.body.footer')
    
    <!-- All JavaScript Files-->
    <script src="{{ asset('frontend/users/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/default/internet-status.js') }}"></script>
    <script src="{{ asset('frontend/users/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/wow.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/default/dark-mode-switch.js') }}"></script>
    <script src="{{ asset('frontend/users/js/ion.rangeSlider.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('frontend/users/js/default/active.js') }}"></script>
    <script src="{{ asset('frontend/users/js/default/clipboard.js') }}"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="{{ asset('backend/js/code/code.js') }}"></script>
    <script src="{{ asset('backend/js/code/validate.min.js') }}"></script>
    <!-- PWA-->
    <script src="{{ asset('frontend/users/js/pwa.js') }}"></script>

    <script>
        @if(Session::has('message'))
        var type = "{{ Session::get('alert-type','info') }}"
        switch (type) {
            case 'info':
                toastr.info(" {{ Session::get('message') }} ");
                break;

            case 'success':
                toastr.success(" {{ Session::get('message') }} ");
                break;

            case 'warning':
                toastr.warning(" {{ Session::get('message') }} ");
                break;

            case 'error':
                toastr.error(" {{ Session::get('message') }} ");
                break;
        }
        @endif
    </script>

  </body>


</html>