@include('layouts.header')

<body class="vertical  dark  ">
    <div class="wrapper">
        <nav class="topnav navbar navbar-light">
            <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
                <i class="fe fe-menu navbar-toggler-icon"></i>
            </button>
            <form class="form-inline mr-auto searchform text-muted">
                <input class="form-control mr-sm-2 bg-transparent border-0 pl-4 text-muted" type="search"
                    placeholder="Type something..." aria-label="Search">
            </form>
            @include('layouts.sidebar')
        </nav>
        <aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
            <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3"
                data-toggle="toggle">
                <i class="fe fe-x"><span class="sr-only"></span></i>
            </a>
            <nav class="vertnav navbar navbar-light">
                <!-- nav bar -->
                <div class="w-100 mb-4 d-flex">
                    <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="./index.html">
                        <img src="{{ asset('tinydash/dark/assets/images/logo.png') }}" alt="Logo" width="120"
                            class="mb-2" style="filter: drop-shadow(0 0 10px rgba(255,255,255,0.9));">
                    </a>
                </div>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown">
                        <a href="#dashboard" class="dropdown-toggle nav-link" onclick="toggleMenu(event, 'dashboard')">
                            <i class="fe fe-home fe-16"></i>
                            <span class="ml-3">Dashboard</span>
                        </a>

                        <ul id="dashboard"
                            class="collapse list-unstyled pl-4 w-100
                         {{ request()->routeIs('dashboard') ? 'show' : '' }}">

                            <li class="nav-item active">
                                <a class="nav-link pl-3" href="{{ route('dashboard') }}">
                                    <i class="fe fe-grid fe-14"></i>
                                    <span class="ml-2">Dashboard</span>
                                </a>
                            </li>
                        </ul>

                    </li>
                </ul>

                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Data Wilayah</span>
                </p>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown">

                        <a href="#ui-elements" class="dropdown-toggle nav-link"
                            onclick="toggleMenu(event, 'ui-elements')">
                            <i class="fe fe-box fe-16"></i>
                            <span class="ml-3 item-text">Data Wilayah</span>
                        </a>

                        <ul id="ui-elements"
                            class="collapse list-unstyled pl-4 w-100
                         {{ request()->routeIs('roles.*', 'users.*', 'wilayah.*', 'jenis-kekerasan.*') ? 'show' : '' }}">

                            <li class="nav-item {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                                <a class="nav-link pl-3" href="{{ route('roles.index') }}">
                                    <i class="fe fe-shield fe-14"></i>
                                    <span class="ml-2 item-text">Roles</span>
                                </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <a class="nav-link pl-3" href="{{ route('users.index') }}">
                                    <i class="fe fe-users fe-14"></i>
                                    <span class="ml-2 item-text">Users</span>
                                </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('wilayah.*') ? 'active' : '' }}">
                                <a class="nav-link pl-3" href="{{ route('wilayah.index') }}">
                                    <i class="fe fe-map-pin fe-14"></i>
                                    <span class="ml-2 item-text">Wilayah</span>
                                </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('jenis-kekerasan.*') ? 'active' : '' }}">
                                <a class="nav-link pl-3" href="{{ route('jenis-kekerasan.index') }}">
                                    <i class="fe fe-alert-triangle fe-14"></i>
                                    <span class="ml-2 item-text">Jenis Kekerasan</span>
                                </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('status-kasus.*') ? 'active' : '' }}">
                                <a class="nav-link pl-3" href="{{ route('status-kasus.index') }}">
                                    <i class="fe fe-flag fe-14"></i>
                                    <span class="ml-2 item-text">Status Kasus</span>
                                </a>
                            </li>


                        </ul>
                    </li>
                </ul>

                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Data Kasus</span>
                </p>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown">
                        <a href="#fileman" class="dropdown-toggle nav-link" onclick="toggleMenu(event, 'fileman')">
                            <i class="fe fe-folder fe-16"></i>
                            <span class="ml-3 item-text">Kasus & Laporan</span>
                        </a>

                        <ul class="collapse list-unstyled pl-4 w-100" id="fileman">
                            <li class="nav-item {{ request()->routeIs('kasus.*') ? 'active' : '' }}">
                                <a class="nav-link pl-3" href="{{ route('kasus.index') }}">
                                    <i class="fe fe-file-text fe-14"></i>
                                    <span class="ml-2">Kasus</span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('korban.*') ? 'active' : '' }}">
                                <a class="nav-link pl-3" href="{{ route('korban.index') }}">
                                    <i class="fe fe-user fe-14"></i>
                                    <span class="ml-2">Korban</span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('pelaku.*') ? 'active' : '' }}">
                                <a class="nav-link pl-3" href="{{ route('pelaku.index') }}">
                                    <i class="fe fe-user-x fe-14"></i>
                                    <span class="ml-2">Pelaku</span>
                                </a>
                            </li>
                        </ul>

                    </li>
                </ul>
                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Data Pendamping</span>
                </p>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown">
                        <a href="#pages" class="dropdown-toggle nav-link" onclick="toggleMenu(event, 'pages')">
                            <i class="fe fe-file fe-16"></i>
                            <span class="ml-3 item-text">Manajemen Pendamping</span>
                        </a>

                        <ul class="collapse list-unstyled pl-4 w-100" id="pages">
                            <li class="nav-item">
                            <li class="nav-item {{ request()->routeIs('timeline-kasus.*') ? 'active' : '' }}">
                                <a class="nav-link pl-3" href="{{ route('timeline-kasus.index') }}">
                                    <i class="fe fe-clock fe-14"></i>
                                    <span class="ml-2 item-text">Timeline Penanganan</span>
                                </a>
                            </li>
                            <li class="nav-item">
                            <li class="nav-item {{ request()->routeIs('pendampingan.*') ? 'active' : '' }}">
                                <a class="nav-link pl-3" href="{{ route('pendampingan.index') }}">
                                    <i class="fe fe-heart fe-14"></i>
                                    <span class="ml-2 item-text">Pendampingan</span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('dokumen-kasus.*') ? 'active' : '' }}">
                                <a class="nav-link pl-3" href="{{ route('dokumen-kasus.index') }}">
                                    <i class="fe fe-folder fe-14"></i>
                                    <span class="ml-2 item-text">Dokumen Kasus</span>
                                </a>
                            </li>
                        </ul>

                    </li>
                </ul>
                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Documentation</span>
                </p>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                        <a class="nav-link" href="../docs/index.html">
                            <i class="fe fe-help-circle fe-16"></i>
                            <span class="ml-3 item-text">Getting Start</span>
                        </a>
                    </li>
                </ul>
                <div class="btn-box w-100 mt-4 mb-1">
                    <a href="https://themeforest.net/item/tinydash-bootstrap-html-admin-dashboard-template/27511269"
                        target="_blank" class="btn mb-2 btn-primary btn-lg btn-block">
                        <i class="fe fe-shield fe-12 mx-2"></i>
                        <span class="small">Tracking Kasus Perempuan dan Anak</span>
                    </a>

                </div>
            </nav>
        </aside>
        <main role="main" class="main-content">
            <div class="container-fluid">
                @yield('content')
            </div> <!-- .container-fluid -->
            <div class="modal fade modal-notif modal-slide" tabindex="-1" role="dialog"
                aria-labelledby="defaultModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-sm" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="defaultModalLabel">Notifications</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="list-group list-group-flush my-n3">
                                <div class="list-group-item bg-transparent">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="fe fe-box fe-24"></span>
                                        </div>
                                        <div class="col">
                                            <small><strong>Package has uploaded successfull</strong></small>
                                            <div class="my-0 text-muted small">Package is zipped and uploaded</div>
                                            <small class="badge badge-pill badge-light text-muted">1m ago</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-group-item bg-transparent">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="fe fe-download fe-24"></span>
                                        </div>
                                        <div class="col">
                                            <small><strong>Widgets are updated successfull</strong></small>
                                            <div class="my-0 text-muted small">Just create new layout Index, form,
                                                table</div>
                                            <small class="badge badge-pill badge-light text-muted">2m ago</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-group-item bg-transparent">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="fe fe-inbox fe-24"></span>
                                        </div>
                                        <div class="col">
                                            <small><strong>Notifications have been sent</strong></small>
                                            <div class="my-0 text-muted small">Fusce dapibus, tellus ac cursus
                                                commodo</div>
                                            <small class="badge badge-pill badge-light text-muted">30m ago</small>
                                        </div>
                                    </div> <!-- / .row -->
                                </div>
                                <div class="list-group-item bg-transparent">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="fe fe-link fe-24"></span>
                                        </div>
                                        <div class="col">
                                            <small><strong>Link was attached to menu</strong></small>
                                            <div class="my-0 text-muted small">New layout has been attached to the
                                                menu</div>
                                            <small class="badge badge-pill badge-light text-muted">1h ago</small>
                                        </div>
                                    </div>
                                </div> <!-- / .row -->
                            </div> <!-- / .list-group -->
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Clear
                                All</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade modal-shortcut modal-slide" tabindex="-1" role="dialog"
                aria-labelledby="defaultModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="defaultModalLabel">Shortcuts</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body px-5">
                            <div class="row align-items-center">
                                <div class="col-6 text-center">
                                    <div class="squircle bg-success justify-content-center">
                                        <i class="fe fe-cpu fe-32 align-self-center text-white"></i>
                                    </div>
                                    <p>Control area</p>
                                </div>
                                <div class="col-6 text-center">
                                    <div class="squircle bg-primary justify-content-center">
                                        <i class="fe fe-activity fe-32 align-self-center text-white"></i>
                                    </div>
                                    <p>Activity</p>
                                </div>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-6 text-center">
                                    <div class="squircle bg-primary justify-content-center">
                                        <i class="fe fe-droplet fe-32 align-self-center text-white"></i>
                                    </div>
                                    <p>Droplet</p>
                                </div>
                                <div class="col-6 text-center">
                                    <div class="squircle bg-primary justify-content-center">
                                        <i class="fe fe-upload-cloud fe-32 align-self-center text-white"></i>
                                    </div>
                                    <p>Upload</p>
                                </div>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-6 text-center">
                                    <div class="squircle bg-primary justify-content-center">
                                        <i class="fe fe-users fe-32 align-self-center text-white"></i>
                                    </div>
                                    <p>Users</p>
                                </div>
                                <div class="col-6 text-center">
                                    <div class="squircle bg-primary justify-content-center">
                                        <i class="fe fe-settings fe-32 align-self-center text-white"></i>
                                    </div>
                                    <p>Settings</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main> <!-- main -->
    </div> <!-- .wrapper -->

    @include('layouts.footer')
    @stack('scripts')
    @session('success')
        <script>
            swal({
                title: "Berhasil!",
                text: "{{ session('success') }}",
                icon: "success",
                button: "OK",
            });
        </script>
    @endsession
    @session('error')
        <script>
            swal({
                title: "Login Gagal!",
                text: "{{ session('error') }}",
                icon: "error",
                button: "Coba Lagi",
            });
        </script>
    @endsession
