<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Client Dashboard - Beauty Blush Salon')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,500,600,700|poppins:300,400,500,600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #c8506e;
            --primary-dark: #a03050;
            --primary-light: #f8e8ec;
            --dark: #1a1a2e;
            --sidebar-width: 260px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #2d1b35 100%);
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s;
        }

        .sidebar-brand {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand h4 {
            font-family: 'Playfair Display', serif;
            color: white;
            font-size: 1.3rem;
            margin: 0;
        }

        .sidebar-brand h4 span { color: var(--primary); }

        .sidebar-user {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-user-avatar {
            width: 45px; height: 45px;
            border-radius: 50%;
            background: var(--primary);
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 1.1rem;
        }

        .sidebar-user-info h6 {
            color: white; margin: 0;
            font-size: 0.9rem; font-weight: 600;
        }

        .sidebar-user-info span {
            color: var(--primary);
            font-size: 0.75rem;
        }

        .sidebar-nav { padding: 15px 0; }

        .sidebar-nav .nav-item { margin: 3px 10px; }

        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.7) !important;
            border-radius: 10px;
            padding: 11px 15px !important;
            display: flex; align-items: center; gap: 10px;
            font-size: 0.9rem; font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(200, 80, 110, 0.2);
            color: white !important;
        }

        .sidebar-nav .nav-link.active {
            background: var(--primary);
            color: white !important;
        }

        .sidebar-nav .nav-link i {
            width: 20px; text-align: center;
            font-size: 0.95rem;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* Top Bar */
        .topbar {
            background: white;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky; top: 0; z-index: 100;
        }

        .topbar-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--dark);
        }

        .topbar-right {
            display: flex; align-items: center; gap: 15px;
        }

        .btn-logout {
            background: #fee2e2;
            color: #dc2626;
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-logout:hover { background: #dc2626; color: white; }

        /* Page Content */
        .page-content { padding: 25px; }

        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border-left: 4px solid var(--primary);
        }

        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }

        .stat-icon {
            width: 55px; height: 55px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }

        .stat-number {
            font-size: 2rem; font-weight: 700;
            color: var(--dark); line-height: 1;
        }

        .stat-label { color: #888; font-size: 0.85rem; margin-top: 5px; }

        /* Table */
        .custom-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }

        .custom-table .table { margin: 0; }
        .custom-table .table thead th {
            background: var(--primary-light);
            color: var(--primary);
            font-weight: 600;
            border: none;
            padding: 15px;
            font-size: 0.85rem;
        }

        .custom-table .table tbody td {
            padding: 14px 15px;
            border-color: #f5f5f5;
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-approved { background: #d1fae5; color: #065f46; }
        .badge-completed { background: #dbeafe; color: #1e40af; }
        .badge-cancelled { background: #fee2e2; color: #991b1b; }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Mobile Sidebar Toggle */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.3rem;
            color: var(--dark);
        }

        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .sidebar-toggle { display: block; }
        }
    </style>

    @yield('styles')
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4>Beauty <span>Blush</span> Salon</h4>
            <small style="color: rgba(255,255,255,0.5); font-size: 0.75rem;">Client Portal</small>
        </div>

        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                {{ strtoupper(substr(session('user_name', 'U'), 0, 1)) }}
            </div>
            <div class="sidebar-user-info">
                <h6>{{ session('user_name') }}</h6>
                <span>Client</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('client.dashboard') }}"
                       class="nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('booking.service') }}"
                       class="nav-link {{ request()->routeIs('booking.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-plus"></i> Book Appointment
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('client.appointments') }}"
                       class="nav-link {{ request()->routeIs('client.appointments*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i> My Appointments
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('client.profile') }}"
                       class="nav-link {{ request()->routeIs('client.profile*') ? 'active' : '' }}">
                        <i class="fas fa-user"></i> My Profile
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <a href="{{ route('home') }}" class="nav-link">
                        <i class="fas fa-globe"></i> Visit Website
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Logout -->
        <div style="padding: 15px; margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1);">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout w-100">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
            </div>
            <div class="topbar-right">
                <span style="font-size: 0.9rem; color: #888;">
                    Welcome, <strong style="color: var(--primary);">{{ session('user_name') }}</strong>
                </span>
            </div>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3 rounded-3" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-3 rounded-3" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Page Content -->
        <div class="page-content">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
    </script>

    @yield('scripts')
</body>
</html>