<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <title>@yield('title', 'Conference Facility Booking')</title>
    <style>
        .brand-link { min-height: 57px; }
        .brand-link .brand-image { float: none; margin-left: 0; margin-right: .65rem; max-height: 34px; width: 34px; object-fit: cover; }
        .content-wrapper { background: #f4f6f9; }
        .main-sidebar .nav-sidebar .nav-link.active { background: #0b7f86; color: #fff; }
        .table td, .table th { vertical-align: middle; }
        .form-control-sm[type="color"] { min-height: 31px; padding: 2px; }
        .compact-form label { color: #6c757d; font-size: .78rem; margin-bottom: .2rem; }
        .company-group-title { font-weight: 700; letter-spacing: .01em; }
    </style>
</head>
@php
    $currentUser = auth()->user();
    $isSuperAdmin = $currentUser?->hasRole(\App\Models\Role::SUPER_ADMIN);
    $isCompanyAdmin = $currentUser?->hasRole(\App\Models\Role::COMPANY_ADMIN);
    $isEndUser = $currentUser?->hasRole(\App\Models\Role::END_USER);
    $pageTitle = trim($__env->yieldContent('page_title')) ?: ucfirst(str_replace('-', ' ', request()->segment(1) ?: 'dashboard'));
@endphp
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <span class="nav-link">{{ $pageTitle }}</span>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-user-circle mr-1"></i>{{ $currentUser?->name }}
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <span class="dropdown-item-text text-muted small">{{ $currentUser?->role?->display_name }}</span>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="dropdown-item" type="submit"><i class="fas fa-sign-out-alt mr-2"></i>Logout</button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ $isSuperAdmin ? '/companies' : '/events' }}" class="brand-link">
            <img src="{{ asset('assests/images/kili.jpeg') }}" alt="Kilimanjaro" class="brand-image img-circle elevation-2">
            <span class="brand-text font-weight-light">Facility Booking</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <span class="img-circle elevation-2 bg-info d-inline-flex align-items-center justify-content-center text-white" style="width:34px;height:34px;">{{ strtoupper(substr($currentUser?->name ?? 'U', 0, 1)) }}</span>
                </div>
                <div class="info">
                    <a href="#" class="d-block">{{ $currentUser?->name }}</a>
                    <small class="text-muted">{{ $currentUser?->role?->display_name }}</small>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    @if($isSuperAdmin || $isCompanyAdmin)
                        <li class="nav-header">FACILITY COMPANIES</li>
                        <li class="nav-item">
                            <a href="/companies" class="nav-link {{ request()->is('companies*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-building"></i><p>Facility Companies</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/users" class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-shield"></i><p>Admin Users</p>
                            </a>
                        </li>
                    @endif

                    @if($isSuperAdmin)
                        <li class="nav-header">SUBSCRIPTIONS</li>
                        <li class="nav-item">
                            <a href="/plans" class="nav-link {{ request()->is('plans*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tags"></i><p>Subscription Plans</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/subscriptions" class="nav-link {{ request()->is('subscriptions*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-receipt"></i><p>Company Subscriptions</p>
                            </a>
                        </li>
                    @endif

                    @if($isCompanyAdmin)
                        <li class="nav-header">FACILITY OPERATIONS</li>
                        <li class="nav-item">
                            <a href="/events" class="nav-link {{ request()->is('events*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-calendar-alt"></i><p>Facility Events</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/bookings" class="nav-link {{ request()->is('bookings*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-ticket-alt"></i><p>Facility Bookings</p>
                            </a>
                        </li>
                    @elseif($isEndUser)
                        <li class="nav-header">BOOK FACILITIES</li>
                        <li class="nav-item">
                            <a href="/events" class="nav-link {{ request()->is('events*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-calendar-alt"></i><p>Available Facilities</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/bookings" class="nav-link {{ request()->is('bookings*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-ticket-alt"></i><p>My Bookings</p>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('page_title', $pageTitle)</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ $isSuperAdmin ? '/companies' : '/events' }}">Home</a></li>
                            <li class="breadcrumb-item active">@yield('page_title', $pageTitle)</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>Kilimanjaro Conference & Facility Booking</strong>
        <div class="float-right d-none d-sm-inline">Admin Console</div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
