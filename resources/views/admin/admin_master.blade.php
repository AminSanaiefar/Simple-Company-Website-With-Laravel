<!-- header -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>EasyAdmin: @yield('title', 'dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc."/>
    <meta name="author" content="Zoyothemes"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('backend/assets/images/favicon.ico')}}">

    <!-- App css -->
    <link href="{{asset('backend/assets/css/app.min.css')}}" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Icons -->
    <link href="{{asset('backend/assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />

    <!-- Toaster -->
    <link href="{{asset('backend/assets/toastr/toastr.min.css')}}" rel="stylesheet" type="text/css" />

    <!-- Additional CSS's -->
    @stack('styles')

</head>
<!-- body start -->
<body data-menu-color="light" data-sidebar="default">

<!-- Begin page -->
<div id="app-layout">
    <!-- Topbar Start -->
    @include('admin.body.header')
    <!-- end Topbar -->

    <!-- Left Sidebar Start -->
    @include('admin.body.sidebar')
    <!-- Left Sidebar End -->

    <!-- Page Content -->
    @yield('content')
    <!-- End Page Content -->

    <!-- Footer Start -->
    @include('admin.body.footer')
    <!-- end Footer -->
</div>
<!-- END wrapper -->

<!-- Vendor -->
<script src="{{asset('backend/assets/libs/jquery/jquery.min.js')}}"></script>
<script src="{{asset('backend/assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('backend/assets/libs/simplebar/simplebar.min.js')}}"></script>
<script src="{{asset('backend/assets/libs/node-waves/waves.min.js')}}"></script>
<script src="{{asset('backend/assets/libs/waypoints/lib/jquery.waypoints.min.js')}}"></script>
<script src="{{asset('backend/assets/libs/jquery.counterup/jquery.counterup.min.js')}}"></script>
<script src="{{asset('backend/assets/libs/feather-icons/feather.min.js')}}"></script>

<!-- Apexcharts JS -->
<script src="{{asset('backend/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

<!-- for basic area chart -->
{{--<script src="https://apexcharts.com/samples/assets/stock-prices.js"></script>--}}

<!-- Widgets Init Js -->
<script src="{{asset('backend/assets/js/pages/analytics-dashboard.init.js')}}"></script>

<!-- Toaster Notification js-->
<script src="{{asset('backend/assets/toastr/toastr.min.js')}}"></script>

<!-- Validate -->
<script src="{{asset('backend/assets/js/validate.min.js')}}"></script>
<script src="{{asset('backend/assets/js/validate-message.js')}}"></script>

<script>
    $(document).ready(function() {
        @if(Session::has('message'))
            <?php echo "toastr.".Session::get('alert-type')."('". Session::get('message') ."')"?>
        @endif
    })
</script>

<!-- Additional scripts -->
@stack('scripts')

<!-- App js-->
<script src="{{asset('backend/assets/js/app.js')}}"></script>

</body>
</html>
