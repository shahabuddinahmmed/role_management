<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Dashboard | Role Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ url('') }}/assets/images/favicon.ico">

    <!-- Bootstrap Css -->
    <link href="{{ url('') }}/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ url('') }}/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ url('') }}/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    @yield('styles')
</head>

<body data-sidebar="dark">
    <!-- Begin page -->
    <div id="layout-wrapper">
        @include('panel.layouts.header')
        <!-- ========== Left Sidebar Start ========== -->
        @include('panel.layouts.sidebar')
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                @include('alert_messages.alerts')
                @yield('content')
                @include('panel.layouts.footer')
            </div>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Right Sidebar -->
    @include('panel.layouts.right_sidebar')
    <!-- /Right-bar -->

    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

    <!-- JAVASCRIPT -->
    <script src="{{ url('') }}/assets/libs/jquery/jquery.min.js"></script>
    <script src="{{ url('') }}/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ url('') }}/assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="{{ url('') }}/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="{{ url('') }}/assets/libs/node-waves/waves.min.js"></script>
    <script src="{{ url('') }}/assets/libs/jquery-sparkline/jquery.sparkline.min.js"></script>

    <!--Morris Chart-->
    <script src="{{ url('') }}/assets/libs/morris.js/morris.min.js"></script>
    <script src="{{ url('') }}/assets/libs/raphael/raphael.min.js"></script>
    <script src="{{ url('') }}/assets/js/pages/dashboard.init.js"></script>

    <!-- form validation script -->
    <script src="{{ url('') }}/assets/js/pages/form-validation.init.js"></script>

    <script src="{{ url('') }}/assets/js/app.js"></script>
    @yield('scripts')
</body>

</html>