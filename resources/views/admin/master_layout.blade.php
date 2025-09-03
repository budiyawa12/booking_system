<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Responsive HTML Admin Dashboard Template based on Bootstrap 5">
    <meta name="author" content="NobleUI">
    <meta name="keywords" content="nobleui, bootstrap, bootstrap 5, bootstrap5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">

    <title>@yield('title')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <!-- End fonts -->

    <!-- core:css -->
    <link rel="stylesheet" href="{{ asset('backend/vendors/core/core.css')}}">
    {{-- @vite('resources/css/app.css') --}}

    {{-- <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> --}}


    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{ asset('backend/vendors/flatpickr/flatpickr.min.css')}}">

    <!-- inject:css -->
    <link rel="stylesheet" href="{{ asset('backend/fonts/feather-font/css/iconfont.css')}}">
    <link rel="stylesheet" href="{{ asset('backend/vendors/flag-icon-css/css/flag-icon.min.css')}}">

    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('backend/css/demo2/style.css')}}">

    <link rel="shortcut icon" href="{{ asset('backend/images/favicon.png')}}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.5/css/lightbox.min.css">

    <!-- Sweetalert -->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css">
     
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('backend/vendors/select2/select2.min.css')}}">
    <link rel="stylesheet" href="{{ asset('backend/vendors/jquery-tags-input/jquery.tagsinput.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/vendors/datatables.net-bs5/dataTables.bootstrap5.css') }}">

    <!-- Dropzone -->
    <link rel="stylesheet" href="{{ asset('backend/vendors/dropzone/dropzone.min.css')}}">
	
</head>

<body>
    <div class="main-wrapper">

        <!-- partial:partials/_sidebar.html -->
        @include('admin.body.sidebar')
        <!-- partial -->

        <div class="page-wrapper">

            <!-- partial:partials/_navbar.html -->
            @include('admin.body.header')
            <!-- partial -->

            @yield('content')

            <!-- partial:partials/_footer.html -->
            @include('admin.body.footer')
            <!-- partial -->

        </div>
    </div>

    <!-- core:js -->
    <script src="{{ asset('backend/vendors/core/core.js')}}"></script>
    <!-- endinject -->

    <!-- Plugin js for this page -->
    <script src="{{ asset('backend/vendors/flatpickr/flatpickr.min.js')}}"></script>
    <script src="{{ asset('backend/vendors/apexcharts/apexcharts.min.js')}}"></script>
    <!-- End plugin js for this page -->

    <!-- inject:js -->
    <script src="{{ asset('backend/vendors/feather-icons/feather.min.js')}}"></script>
    <script src="{{ asset('backend/js/template.js')}}"></script>
    <!-- endinject -->

    <!-- Custom js for this page -->
    <script src="{{ asset('backend/js/dashboard-dark.js')}}"></script>
    <!-- End custom js for this page -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.5/js/lightbox.min.js"></script>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="{{ asset('backend/js/code/code.js') }}"></script>
    <script src="{{ asset('backend/js/code/validate.min.js') }}"></script>

    <!-- table -->
	<script src="{{ asset('backend/vendors/datatables.net/jquery.dataTables.js') }}"></script>
	<script src="{{ asset('backend/vendors/datatables.net-bs5/dataTables.bootstrap5.js') }}"></script>

    <!-- Select2 -->
    <script src="{{ asset('backend/vendors/select2/select2.min.js')}}"></script>
    <script src="{{ asset('backend/js/select2.js')}}"></script>
    <script src="{{ asset('backend/vendors/jquery-tags-input/jquery.tagsinput.min.js') }}"></script>
    <script src="{{ asset('backend/js/tags-input.js') }}"></script>

    <!-- Dropzone -->
    <script src="{{ asset('backend/vendors/dropzone/dropzone.min.js')}}"></script>

    <!-- jQuery (jika belum ada) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

{{-- <!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}
@yield('script')   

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