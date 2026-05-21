<!DOCTYPE html>
<html lang="en">

<head>
    <!-- meta tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- title -->
    <title>Desa Hutauruk</title>

    <!-- favicon -->
    <link rel="icon" type="image/x-icon" href="{{ URL::asset('/backend/assets/images/logo_taput.png') }}">

    <!-- css -->
    <link rel="stylesheet" href="{{ asset('frontend/eduka/assets/css/bootstrap.min.css') }} ">
    <link rel="stylesheet" href="{{ asset('frontend/eduka/assets/css/all-fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/eduka/assets/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/eduka/assets/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/eduka/assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/eduka/assets/css/style.css') }}">

</head>

<body class="home-3">

    <!-- preloader -->
    {{-- <div class="preloader">
        <div class="loader-book">
            <div class="loader-book-page"></div>
            <div class="loader-book-page"></div>
            <div class="loader-book-page"></div>
        </div>
    </div> --}}
    <!-- preloader end -->

    <!-- header area -->
    @include('layouts.frontend.header')
    <!-- header area end -->


    <!-- popup search -->
    @include('layouts.frontend.pop_up_search')
    <!-- popup search end -->

    <!-- main content -->
    <main class="main">
        @yield('content')  {{-- Content will be injected here --}}
    </main>
    <!-- end main content -->

    <!-- footer area -->
    @include('layouts.frontend.footer')
    <!-- footer area end -->




    <!-- scroll-top -->
    <a href="#" id="scroll-top"><i class="far fa-arrow-up-from-arc"></i></a>
    <!-- scroll-top end -->


    <!-- js -->
    <script src="{{ asset('frontend/eduka/assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('frontend/eduka/assets/js/modernizr.min.js') }}"></script>
    <script src="{{ asset('frontend/eduka/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/eduka/assets/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('frontend/eduka/assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('frontend/eduka/assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('frontend/eduka/assets/js/jquery.appear.min.js') }}"></script>
    <script src="{{ asset('frontend/eduka/assets/js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('frontend/eduka/assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/eduka/assets/js/counter-up.js') }}"></script>
    <script src="{{ asset('frontend/eduka/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('frontend/eduka/assets/js/main.js') }}"></script>

</body>

</html>