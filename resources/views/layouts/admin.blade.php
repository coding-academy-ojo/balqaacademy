<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="admin dashboard - registration process - coding academy by orange">
    <meta name="keywords" content="statistics, registration, coding, orange, laravel, learning, OCA">
    <meta name="author" content="Marya Alzubi">
    <title>@yield('title')</title>

    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500,600%7CIBM+Plex+Sans:300,400,500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
          integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/vendors/css/vendors.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/vendors/css/charts/apexcharts.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/vendors/css/extensions/dragula.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/vendors/css/pickers/daterange/daterangepicker.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/vendors/css/extensions/swiper.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/vendors/css/tables/datatable/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css') }}">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/css/bootstrap-extended.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/css/colors.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/css/components.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/css/themes/dark-layout.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/css/themes/semi-dark-layout.min.css') }}">
    <!-- END: Theme CSS-->

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/css/core/menu/menu-types/vertical-menu.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/css/pages/chart-chartist.min.css') }}">
    <!-- END: Page CSS-->

    @yield('head')

    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/custom/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">

    <style>
        /* Topbar */
        .oj-admin-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 14px;
            z-index: 1040;
        }
        @media (min-width: 1200px) {
            .oj-admin-topbar { left: 260px; }
        }

        .oj-burger-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #0f172a;
            font-size: 22px;
            cursor: pointer;
        }
        @media (min-width: 1200px) {
            .oj-burger-btn { display: none; }
        }

        /* Backdrop */
        .oj-drawer-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1050;
        }
        body.oj-drawer-open .oj-drawer-backdrop {
            display: block;
        }

        /* Ensure .main-menu-content is always visible and scrollable */
        .main-menu .main-menu-content {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            height: calc(100vh - 70px) !important;
            overflow-y: auto !important;
            position: relative !important;
        }
        .main-menu .main-menu-content .navigation {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        .main-menu .main-menu-content .navigation .nav-item a {
            display: flex !important;
            align-items: center;
            visibility: visible !important;
            opacity: 1 !important;
        }
        .main-menu .main-menu-content .navigation .menu-title {
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        /* Mobile / tablet off-canvas sidebar */
        @media (max-width: 1199.98px) {
            body.vertical-layout .main-menu,
            body.vertical-layout .main-menu.menu-fixed {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                height: 100vh !important;
                width: 260px !important;
                display: block !important;
                background: #ffffff !important;
                transform: translate3d(-100%, 0, 0) !important;
                transition: transform 0.25s ease !important;
                z-index: 1060 !important;
                visibility: visible !important;
                opacity: 1 !important;
            }
            body.oj-drawer-open.vertical-layout .main-menu,
            body.oj-drawer-open.vertical-layout .main-menu.menu-fixed {
                transform: translate3d(0, 0, 0) !important;
            }
            body.vertical-layout .app-content,
            body.vertical-layout .app-content.content {
                margin-left: 0 !important;
                padding-top: 60px !important;
                min-width: 0;
            }
        }

        @media (min-width: 1200px) {
            body.vertical-layout .app-content,
            body.vertical-layout .app-content.content {
                padding-top: 60px !important;
                min-width: 0;
            }
        }
    </style>

    <!-- Single Chart.js version (v3) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.0.1/chart.min.js"
            integrity="sha512-2uu1jrAmW1A+SMwih5DAPqzFS2PI+OPw79OVLS4NJ6jGHQ/GmIVDDlWwz4KLO8DnoUmYdU8hTtFcp8je6zxbCg=="
            crossorigin="anonymous"></script>
</head>

<body>
<div class="vertical-layout vertical-menu-modern 2-columns navbar-sticky footer-static"
     data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">

    <!-- Topbar -->
    <header class="oj-admin-topbar">
        <div class="d-flex align-items-center" style="gap:10px;">
            <button type="button" class="oj-burger-btn" id="ojBurgerBtn" aria-label="Open menu" aria-expanded="false">
                <i class="bx bx-menu"></i>
            </button>
            <span class="d-xl-none font-weight-bold" style="color:#FF6600;">Coding Academy</span>
        </div>

        <div class="dropdown dropdown-user nav-item">
            <a class="dropdown-toggle nav-link dropdown-user-link d-flex align-items-center" href="javascript:void(0);" data-toggle="dropdown">
                <span class="user-name text-capitalize mr-50">{{ optional(Auth::guard('admin')->user())->fname ?? 'Admin' }}</span>
                <i class="bx bx-caret-down"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right pb-0">
                <a class="dropdown-item" href="{{ route('admin.logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bx bx-power-off mr-50"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    </header>

    <div class="oj-drawer-backdrop" id="ojDrawerBackdrop"></div>

    <!-- Main Menu -->
    <div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
        <div class="navbar-header">
            <ul class="nav navbar-nav flex-row align-items-center justify-content-between w-100 px-1">
                <li class="nav-item mr-auto">
                    <a class="navbar-brand" href="{{ route('admin.dashboard2025') }}">
                        <h4 class="text-warning mb-0">Coding Academy</h4>
                    </a>
                </li>
                <li class="nav-item d-xl-none">
                    <button type="button" class="btn btn-sm btn-light" id="ojCloseDrawerBtn" aria-label="Close menu">&times;</button>
                </li>
            </ul>
        </div>
        <div class="shadow-bottom"></div>
        <div class="main-menu-content">
            <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" data-icon-style="lines">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard2025') }}">
                        <i class="bx bx-line-chart"></i>
                        <span class="menu-title text-truncate">DigiSkills Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('users.index') }}">
                        <i class="bx bxs-user-detail"></i>
                        <span class="menu-title text-truncate">Manage Applicants</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('notifications.index') }}">
                        <i class="bx bxs-bell-ring"></i>
                        <span class="menu-title text-truncate">Manage Notifications</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('questionnaires.index') }}">
                        <i class="bx bx-help-circle"></i>
                        <span class="menu-title text-truncate">Manage Questionnaires</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admins.index') }}">
                        <i class="bx bx-user-circle"></i>
                        <span class="menu-title text-truncate">Manage Admins</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Content -->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">
            <div class="content-header row"></div>
            <div class="content-body">
                @yield('main')
            </div>
        </div>
    </div>
</div>

<!-- Vendor JS -->
<script src="{{ asset('admin-assets/vendors/js/vendors.min.js') }}"></script>
<script src="{{ asset('admin-assets/fonts/LivIconsEvo/js/LivIconsEvo.tools.min.js') }}"></script>
<script src="{{ asset('admin-assets/fonts/LivIconsEvo/js/LivIconsEvo.defaults.min.js') }}"></script>
<script src="{{ asset('admin-assets/fonts/LivIconsEvo/js/LivIconsEvo.min.js') }}"></script>

<!-- Page Vendor JS -->
<script src="{{ asset('admin-assets/vendors/js/tables/datatable/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin-assets/vendors/js/tables/datatable/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin-assets/vendors/js/tables/datatable/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('admin-assets/vendors/js/tables/datatable/buttons.html5.min.js') }}"></script>
<script src="{{ asset('admin-assets/vendors/js/tables/datatable/buttons.print.min.js') }}"></script>
<script src="{{ asset('admin-assets/vendors/js/tables/datatable/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin-assets/vendors/js/tables/datatable/pdfmake.min.js') }}"></script>
<script src="{{ asset('admin-assets/vendors/js/tables/datatable/vfs_fonts.js') }}"></script>
<script src="{{ asset('admin-assets/vendors/js/extensions/moment.min.js') }}"></script>
<script src="{{ asset('admin-assets/vendors/js/pickers/daterange/daterangepicker.js') }}"></script>
<script src="{{ asset('admin-assets/vendors/js/charts/apexcharts.min.js') }}"></script>
<script src="{{ asset('admin-assets/vendors/js/extensions/dragula.min.js') }}"></script>
<script src="{{ asset('admin-assets/vendors/js/extensions/swiper.min.js') }}"></script>

<!-- Theme JS -->
<script src="{{ asset('admin-assets/js/scripts/configs/vertical-menu-light.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/core/app-menu.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/core/app.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/scripts/components.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/scripts/footer.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/scripts/customizer.min.js') }}"></script>

<!-- Page JS -->
<script src="{{ asset('admin-assets/js/scripts/pages/dashboard-ecommerce.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/scripts/datatables/datatable.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/scripts/forms/wizard-steps.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/scripts/charts/chart-chartist.min.js') }}"></script>

@yield('script')

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    @if(session('status_store'))
    swal({ title: "{{ session('status_store') }}", icon: "success", button: "ok" });
    @endif
    @if(session('status_update'))
    swal({ title: "{{ session('status_update') }}", icon: "success", button: "ok" });
    @endif
    @if(session('status_destroy'))
    swal({ title: "{{ session('status_destroy') }}", icon: "error", button: "ok" });
    @endif

    document.addEventListener('DOMContentLoaded', function () {
        var burgerBtn = document.getElementById('ojBurgerBtn');
        var closeBtn  = document.getElementById('ojCloseDrawerBtn');
        var backdrop  = document.getElementById('ojDrawerBackdrop');

        function setDrawer(open) {
            document.body.classList.toggle('oj-drawer-open', open);
            document.body.classList.toggle('menu-open', open);
            if (burgerBtn) burgerBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        if (burgerBtn) {
            burgerBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                setDrawer(!document.body.classList.contains('oj-drawer-open'));
            });
        }
        if (closeBtn) closeBtn.addEventListener('click', function () { setDrawer(false); });
        if (backdrop) backdrop.addEventListener('click', function () { setDrawer(false); });

        document.querySelectorAll('.main-menu-content .navigation a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 1200) setDrawer(false);
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1200) setDrawer(false);
        });
    });
</script>
</body>
</html>