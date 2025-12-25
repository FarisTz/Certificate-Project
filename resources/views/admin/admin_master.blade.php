<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Student management system | Dashboard</title>
        <link href="{{ asset('backend/css/style.min.css') }}" rel="stylesheet" >
        <link href="{{ asset('backend/css/styles.css') }}" rel="stylesheet" >

        {{-- TOASTR AND SWEETALERT --}}
        <link rel="stylesheet" href="{{ asset('backend/css/toastr.min.css') }}">
        <link rel="stylesheet" href="{{ asset('backend/css/sweetalert2.min.css') }}">

        <!--internal styles -->
        <style>
            /* Preloader background */
            #preloader {
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: #07b1ff73;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            }

            /* Spinner */
            .loader {
            width: 70px;
            height: 70px;
            animation: spin 1.5s linear infinite;
            }

            @keyframes spin {
            0%   { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
            }
            .nav .active{

                font-weight: bold;

            }

        </style>
    </head>
    <body class="sb-nav-fixed">
        @include('admin.body.navbar')
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
             @include('admin.body.sidebar')
            </div>
            <div id="layoutSidenav_content">
                <main>
                    {{-- <div id="preloader">
                       <img class="loader"  src="{{ asset('backend/logo.png') }}" alt="">
                    </div> --}}
                    @yield('content')
                </main>
            @include('admin.body.footer')
            </div>
        </div>




           {{-- SCRIPTS  FOR TOASTR AND SWEETALERT--}}

        <script src="{{ asset('backend/js/jquery.min.js') }}"></script>
        <script src="{{ asset('backend/js/toastr.min.js') }}"></script>
        <script src="{{ asset('backend/js/sweetalert2.min.js') }}"></script>

        <script>
            @if(Session::has('message'))
            var type = "{{ Session::get('alert-type','info') }}"
            switch(type){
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


        <script src="{{ asset('backend/js/code.js') }}"></script>

         <script src="{{ asset('backend/js/all.js') }}"></script>
         <script src="{{ asset('backend/js/simple-datatables.min.js') }}" ></script>
         <script src="{{ asset('backend/js/Chart.min.js') }}" ></script>

         <script src="{{ asset('backend/js/scripts.js') }}"></script>
         <script src="{{ asset('backend/js/bootstrap.bundle.min.js') }}"></script>

        <script src="{{ asset('backend/js/datatables-simple-demo.js') }}"></script>



    </body>
</html>
