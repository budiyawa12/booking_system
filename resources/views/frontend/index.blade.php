<!DOCTYPE HTML>
<html>
	<head>
		<title>Booking System</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />

        <!-- CSS -->
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap.min.css') }}" />
		<link rel="stylesheet" href="{{ asset('frontend/assets/css/main.css') }}" />
		<noscript><link rel="stylesheet" href="{{ asset('frontend/assets/css/noscript.css') }}" /></noscript>
        <!-- PWA -->
        <link rel="manifest" href="{{ asset('manifest.json') }}">
        <meta name="theme-color" content="#0d6efd">

        <script>
            if ("serviceWorker" in navigator) {
                window.addEventListener("load", function() {
                    navigator.serviceWorker.register("/service-worker.js")
                    .then(reg => console.log("Service Worker registered:", reg))
                    .catch(err => console.log("Service Worker registration failed:", err));
                });
            }
        </script>

	</head>
	<body class="is-preload">
        <div id="wrapper">
            @include('frontend.body.header') 

            <div id="main">
                @include('frontend.body.intro')
                @include('frontend.body.work')
                @include('frontend.body.about')
                @include('frontend.body.contact')
                @include('frontend.body.propile')
                {{-- @include('frontend.body.book_list') --}}
                @include('frontend.body.elements')
            </div>

            @include('frontend.body.footer')
        </div>

		<!-- BG -->
		<div id="bg"></div>

		<!-- Scripts -->
        <script src="{{ asset('frontend/assets/js/jquery.min.js') }}"></script>
        <script src="{{ asset('frontend/assets/js/browser.min.js') }}"></script>
        <script src="{{ asset('frontend/assets/js/breakpoints.min.js') }}"></script>
        <script src="{{ asset('frontend/assets/js/util.js') }}"></script>
        <script src="{{ asset('frontend/assets/js/main.js') }}"></script>

	</body>
</html>
