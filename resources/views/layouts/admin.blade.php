<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard - Beauty Blush Salon')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,500,600,700|poppins:300,400,500,600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #c8506e;
            --primary-dark: #a03050;
            --primary-light: #f8e8ec;
            --dark: #1a1a2e;
            --sidebar-width: 265px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s;
        }

        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 2px; }

        .sidebar-brand {
            padding: 22px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-brand h4 {
            font-family: 'Playfair Display', serif;
            color: white; font-size: 1.25rem; margin: 0;
        }

        .sidebar-brand h4 span { color: var(--primary); }

        .sidebar-admin-info {
            padding: 18px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 12px;
        }

        .admin-avatar {
            width: 42px; height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #8b2252);
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 1rem;
        }

        .admin-info h6 { color: white; margin: 0; font-size: 0.88rem; font-weight: 600; }
        .admin-info span { color: #f4a0b5; font-size: 0.72rem; }

        .sidebar-menu-title {
            padding: 15px 20px 5px;
            color: rgba(255,255,255,0.3);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-nav .nav-item { margin: 2px 10px; }

        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.65) !important;
            border-radius: 10px;
            padding: 10px 15px !important;
            display: flex; align-items: center; gap: 10px;
            font-size: 0.875rem; font-weight: 500;
            transition: all 0.3s; text-decoration: none;
        }

        .sidebar-nav .nav-link:hover {
            background: rgba(200,80,110,0.15);
            color: white !important;
        }

        .sidebar-nav .nav-link.active {
            background: var(--primary) !important;
            color: white !important;
        }

        .sidebar-nav .nav-link i { width: 18px; text-align: center; font-size: 0.9rem; }

        .sidebar-logout {
            padding: 15px;
            border-top: 1px solid rgba(255,255,255,0.08);
            margin-top: 10px;
        }

        .btn-sidebar-logout {
            width: 100%; background: rgba(220,38,38,0.15);
            color: #fca5a5; border: 1px solid rgba(220,38,38,0.2);
            border-radius: 10px; padding: 10px;
            font-size: 0.875rem; font-weight: 600;
            cursor: pointer; transition: all 0.3s;
        }

        .btn-sidebar-logout:hover { background: #dc2626; color: white; }

        /* Main */
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }

        .topbar {
            background: white;
            padding: 14px 25px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 1px 10px rgba(0,0,0,0.06);
            position: sticky; top: 0; z-index: 100;
        }

        .topbar-left { display: flex; align-items: center; gap: 15px; }

        .sidebar-toggle {
            display: none; background: none; border: none;
            font-size: 1.2rem; color: var(--dark); cursor: pointer;
        }

        .page-title { font-size: 1.15rem; font-weight: 700; color: var(--dark); margin: 0; }

        .topbar-right { display: flex; align-items: center; gap: 12px; }

        /* Stats */
        .stat-card {
            background: white; border-radius: 15px;
            padding: 22px; box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            transition: all 0.3s; position: relative; overflow: hidden;
        }

        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }

        .stat-card::before {
            content: ''; position: absolute;
            top: 0; left: 0; right: 0; height: 3px;
        }

        .stat-card.pink::before { background: linear-gradient(to right, #c8506e, #f4a0b5); }
        .stat-card.blue::before { background: linear-gradient(to right, #3b82f6, #93c5fd); }
        .stat-card.green::before { background: linear-gradient(to right, #10b981, #6ee7b7); }
        .stat-card.orange::before { background: linear-gradient(to right, #f59e0b, #fcd34d); }
        .stat-card.purple::before { background: linear-gradient(to right, #8b5cf6, #c4b5fd); }

        .stat-icon {
            width: 52px; height: 52px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }

        .stat-number { font-size: 1.9rem; font-weight: 800; color: var(--dark); line-height: 1; }
        .stat-label { color: #9ca3af; font-size: 0.82rem; margin-top: 4px; }

        /* Cards */
        .content-card {
            background: white; border-radius: 15px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05); overflow: hidden;
        }

        .content-card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #f3f4f6;
            display: flex; align-items: center; justify-content: space-between;
        }

        .content-card-header h5 {
            font-weight: 700; color: var(--dark); margin: 0; font-size: 1rem;
        }

        .table thead th {
            background: #fdf2f5; color: var(--primary);
            font-weight: 600; font-size: 0.8rem;
            border: none; padding: 14px 16px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 13px 16px; border-color: #f9fafb;
            vertical-align: middle; font-size: 0.875rem;
        }

        .status-badge {
            padding: 4px 12px; border-radius: 20px;
            font-size: 0.78rem; font-weight: 600;
        }

        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-approved { background: #d1fae5; color: #065f46; }
        .badge-completed { background: #dbeafe; color: #1e40af; }
        .badge-cancelled { background: #fee2e2; color: #991b1b; }
        .badge-paid { background: #d1fae5; color: #065f46; }

        .page-content { padding: 22px; }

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
        <small style="color: rgba(255,255,255,0.4); font-size: 0.72rem;">Admin Panel</small>
    </div>

    <div class="sidebar-admin-info">
        <div class="admin-avatar">
            {{ strtoupper(substr(session('user_name', 'A'), 0, 1)) }}
        </div>
        <div class="admin-info">
            <h6>{{ session('user_name') }}</h6>
            <span>Administrator</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-menu-title">Main</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
            </li>
        </ul>

        <div class="sidebar-menu-title">Manage</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('admin.services') }}"
                   class="nav-link {{ request()->routeIs('admin.services*') ? 'active' : '' }}">
                    <i class="fas fa-spa"></i> Services
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.stylists') }}"
                   class="nav-link {{ request()->routeIs('admin.stylists*') ? 'active' : '' }}">
                    <i class="fas fa-user-tie"></i> Stylists
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.timeslots') }}"
                   class="nav-link {{ request()->routeIs('admin.timeslots*') ? 'active' : '' }}">
                    <i class="fas fa-clock"></i> Time Slots
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.appointments') }}"
                   class="nav-link {{ request()->routeIs('admin.appointments*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i> Appointments
                </a>
            </li>
        </ul>

        <div class="sidebar-menu-title">Reports</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('admin.payments') }}"
                   class="nav-link {{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
                    <i class="fas fa-credit-card"></i> Payments
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.clients') }}"
                   class="nav-link {{ request()->routeIs('admin.clients*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Clients
                </a>
            </li>
        </ul>

        <div class="sidebar-menu-title">Account</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('admin.profile') }}"
                   class="nav-link {{ request()->routeIs('admin.profile*') ? 'active' : '' }}">
                    <i class="fas fa-user-cog"></i> Profile
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('home') }}" class="nav-link">
                    <i class="fas fa-globe"></i> Visit Website
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-sidebar-logout">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </button>
        </form>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <h5 class="page-title">@yield('page-title', 'Dashboard')</h5>
        </div>
        <div class="topbar-right">
            <span style="font-size: 0.875rem; color: #6b7280;">
                Welcome, <strong style="color: var(--primary);">{{ session('user_name') }}</strong>
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-3 border-0 rounded-3">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show m-3 border-0 rounded-3">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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