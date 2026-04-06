<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Meta -->
    <meta name="description" content="Good Tickets Generate and Scan Code Barcode">
    <meta name="author" content="Jun">

    <title>{{ config('app.name', 'Good Tickets') }}</title>

    <link rel="shortcut icon" href="{{ asset('assets/img/icon/barcode.png') }}" />

    <!-- vendor css -->
    <link href="{{ asset('assets/lib/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/ionicons/css/ionicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/typicons.font/typicons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/flag-icon-css/css/flag-icon.min.css') }}" rel="stylesheet">

    <!-- azia CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/azia.css') }}">

    <!-- Toast -->
    <link rel="stylesheet" href="{{ asset('assets/lib/jquery-toast-plugin/jquery.toast.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/lib/sweetalert/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
    <!-- ....... -->

    <!-- Custom Css -->
    <link rel="stylesheet" href="{{ asset('assets/customcss/style.css') }}">
    <!-- Custom Css -->

    <!-- Data table -->
    <link rel="stylesheet" href="{{ asset('assets/lib/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/lib/datatables.net-bs4/select.dataTables.min.css') }}">
    <!-- End Data table -->

    @yield('pagecss')

</head>

<body>
    <div class="wrapper">
        @if(!isset($nav_header))
        <div class="az-header">
            <div class="container">
                <div class="az-header-left">
                    <a href="index.html" class="az-logo text-capitalize"><span></span> Good Tickets</a>
                    <a href="" id="azMenuShow" class="az-header-menu-icon d-lg-none"><span></span></a>
                </div><!-- az-header-left -->
                <div class="az-header-menu">
                    <div class="az-header-menu-header">
                        <a href="index.html" class="az-logo text-capitalize"><span></span> Good Tickets</a>
                        <a href="" class="close">&times;</a>
                    </div><!-- az-header-menu-header -->
                    <ul class="nav">
                        <li class="nav-item @if(isset($home)) active show @endif">
                            <a href="{{ route('home') }}" class="nav-link"><i class="typcn typcn-chart-area-outline"></i> Dashboard</a>
                        </li>
                        <li class="nav-item @if(isset($generate)) active show @endif">
                            <a href="{{ route('generate') }}" class="nav-link"><i class="icon ion-md-barcode mr-2"></i> Generate</a>
                        </li>
                        <li class="nav-item @if(isset($tickets_page)) active show @endif">
                            <a href="" class="nav-link with-sub"><i class="far fa-file mr-2"></i> Tickets Data</a>
                            <div class="az-menu-sub">
                                <div class="container">
                                    <div>
                                        <nav class="nav">
                                            <a href="{{ route('tickets') }}" class="nav-link"><i class="far fa-file mr-2"></i> Tickets</a>
                                            <a href="{{ route('tickets.sold') }}" class="nav-link"><i class="far fa-file mr-2"></i> Tickets Sold</a>
                                        </nav>
                                    </div>
                                </div><!-- container -->
                            </div>
                        </li>
                        <li class="nav-item @if(isset($form)) active show @endif">
                            <a href="{{ route('form') }}" class="nav-link"><i class="far fa-file-alt mr-2"></i> Forms</a>
                        </li>
                        <li class="nav-item">
                            <a href="" class="nav-link with-sub"><i class="typcn typcn-book"></i> Report</a>
                            <div class="az-menu-sub">
                                <div class="container">
                                    <div>
                                        <nav class="nav">
                                            <a href="elem-buttons.html" class="nav-link"><i class="typcn typcn-chart-bar-outline mr-2"></i> Statistik</a>
                                            <a href="elem-dropdown.html" class="nav-link"><i class="far fa-file mr-2"></i> Report Data</a>
                                        </nav>
                                    </div>
                                </div><!-- container -->
                            </div>
                        </li>
                    </ul>
                </div><!-- az-header-menu -->
                <div class="az-header-right">
                    <!-- <a href="#" target="_blank" class="az-header-search-link"><i class="far fa-file-alt"></i></a>
                    <a href="" class="az-header-search-link"><i class="fas fa-search"></i></a>
                    <div class="az-header-message">
                        <a href="#"><i class="typcn typcn-messages"></i></a>
                    </div> -->
                    <!-- az-header-message -->
                    <!-- Az-header-right -->
                    <!-- az-header-notification -->
                    <div class="dropdown az-profile-menu">
                        <a href="" class="az-img-user"><img src="{{ asset('assets/img/faces/user.svg') }}" alt=""></a>
                        <div class="dropdown-menu">
                            <div class="az-dropdown-header d-sm-none">
                                <a href="" class="az-header-arrow"><i class="icon ion-md-arrow-back"></i></a>
                            </div>
                            <div class="az-header-profile">
                                <div class="az-img-user">
                                    <img src="{{ asset('assets/img/faces/user.svg') }}" alt="">
                                </div><!-- az-img-user -->
                                <h6>{{ Auth::user()->name }}</h6>
                                <span>Welcome To Aplication</span>
                            </div><!-- az-header-profile -->

                            <!-- <a href="" class="dropdown-item"><i class="typcn typcn-user-outline"></i> My Profile</a>
                            <a href="" class="dropdown-item"><i class="typcn typcn-edit"></i> Edit Profile</a>
                            <a href="" class="dropdown-item"><i class="typcn typcn-time"></i> Activity Logs</a>
                            <a href="" class="dropdown-item"><i class="typcn typcn-cog-outline"></i> Account Settings</a> -->
                            <a href="javascript:void(0)" class="dropdown-item"></a>
                            <a href="#" class="dropdown-item" onclick="logout_app()"><i class="typcn typcn-power-outline"></i> Sign Out</a>
                        </div><!-- dropdown-menu -->
                    </div>
                </div><!-- az-header-right -->
            </div><!-- container -->
        </div><!-- az-header -->
        @endif

        <div class="az-content az-content-dashboard">
            <div class="container">
                <div class="az-content-body">
                    @yield('content')
                </div><!-- az-content-body -->
            </div>
        </div><!-- az-content -->

        <div class="az-footer ht-40">
            <div class="container ht-100p pd-t-0-f">
                <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © Jun 2022</span>
                <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"> Support By <a href="https://www.bootstrapdash.com/bootstrap-admin-template/" target="_blank">Bootstrap admin templates</a> from Bootstrapdash.com</span>
            </div><!-- container -->
        </div><!-- az-footer -->
    </div>

    @yield('modalpage')

    <!-- Konfirmation Logout -->
    <div class="modal fade" id="modal-good-logout" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Are you sure ?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to exit the app ?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-icon-text px-4 py-2" data-dismiss="modal"><i class="ti-close btn-icon-prepend"></i>No</button>
                    <button type="button" class="btn btn-danger btn-icon-text px-4 py-2" id="btn-logout-execute"><i class="ti-trash btn-icon-prepend"></i>Yes</button>
                </div>
            </div>
        </div>
    </div>


    <script src="{{ asset('assets/lib/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/lib/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/lib/ionicons/ionicons.js') }}"></script>
    <script src="{{ asset('assets/lib/jquery.flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('assets/lib/jquery.flot/jquery.flot.resize.js') }}"></script>
    <script src="{{ asset('assets/lib/chart.js/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/lib/peity/jquery.peity.min.js') }}"></script>

    <script src="{{ asset('assets/js/azia.js') }}"></script>
    <script src="{{ asset('assets/js/chart.flot.sampledata.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.sampledata.js') }}"></script>

    <!-- Toast dan sweetalert -->
    <script src="{{ asset('assets/lib/jquery-toast-plugin/jquery.toast.min.js') }}"></script>
    <script src="{{ asset('assets/lib/sweetalert/sweetalert2/sweetalert2.min.js') }}"></script>
    <!-- ............. -->

    <!-- Data Table -->
    <script src="{{ asset('assets/lib/datatables.net-bs4/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('assets/lib/datatables.net-bs4/js/dataTables.bootstrap4.js') }}"></script>
    <!-- End Data Table -->

    <!-- Custom js -->
    <script src="{{ asset('assets/customjs/customjs.js') }}"></script>

    <!-- Js Custome Per Page -->
    <script>
        let url = "<?= url('') ?>";
        let token = "<?= Illuminate\Support\Facades\Session::token() ?>";
    </script>

    @yield('pagejs')

    @if(session('success'))
    <script>
        notif('<?= session('success') ?>', 'info');
    </script>
    @endif
</body>

</html>