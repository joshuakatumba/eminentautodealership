<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Eminent Auto & Ledgers Ltd</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/favicon-admin.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-32x32.png') }}">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @yield('styles')
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --dark-color: #34495e;
            --light-color: #ecf0f1;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .admin-sidebar {
            background: white;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .admin-sidebar .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .admin-sidebar .sidebar-header h3 {
            color: var(--primary-color);
            margin: 0;
            font-size: 1.5rem;
        }
        
        .admin-sidebar .sidebar-header img {
            opacity: 0.9;
        }
        
        .admin-sidebar .nav-link {
            color: #495057;
            padding: 12px 20px;
            border-radius: 0;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: var(--secondary-color);
            background-color: #f8f9fa;
            border-left-color: var(--secondary-color);
        }
        
        .admin-sidebar .nav-link i {
            width: 20px;
            margin-right: 10px;
            color: var(--secondary-color);
        }
        
        .admin-main {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }
        
        /* Responsive font sizing: base scales with --admin-font-scale */
        html {
            font-size: calc(16px * var(--admin-font-scale, 1));
        }
        @media (max-width: 576px) {
            html {
                font-size: calc(15px * var(--admin-font-scale, 1));
            }
        }
        @media (max-width: 400px) {
            html {
                font-size: calc(14px * var(--admin-font-scale, 1));
            }
        }

        /* Reusable horizontal scroll utilities for tables/forms */
        .responsive-scroll {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            touch-action: pan-x;
        }
        .responsive-scroll::-webkit-scrollbar { height: 8px; }
        .responsive-scroll::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 4px; }
        .responsive-scroll-hint {
            font-size: 0.85rem;
            color: #6c757d;
        }
        /* Ensure actual overflow even when Bootstrap wraps the table */
        .responsive-scroll .table-responsive,
        .responsive-scroll .table {
            min-width: 1000px;
        }
        /* Force actual overflow on very small screens */
        @media (max-width: 576px) {
            .responsive-scroll .table-responsive,
            .responsive-scroll .table,
            .responsive-scroll form {
                min-width: 720px;
            }
            
            .responsive-scroll .vehicles-table {
                min-width: 500px; /* Much more compact for mobile */
            }
        }
        
        /* Compact table styling */
        .table-compact {
            table-layout: fixed;
            width: 1170px; /* Adjusted for vehicles table columns */
        }
        
        /* Vehicles table specific width */
        .table-compact.vehicles-table {
            width: 1170px; /* Sum of all vehicle column widths */
        }
        
        /* Mobile specific table width adjustments */
        @media (max-width: 768px) {
            .table-compact.vehicles-table {
                width: 600px; /* Further reduced for mobile */
            }
        }
        
        @media (max-width: 576px) {
            .table-compact.vehicles-table {
                width: 500px; /* Even more compact for small screens */
            }
        }
        
        .table-compact th,
        .table-compact td {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            padding: 0.5rem 0.3rem;
        }
        
        /* Allow action column to show buttons properly */
        .table-compact td:last-child {
            overflow: visible;
            white-space: nowrap;
            position: relative;
        }
        
        .table-compact .btn-group-mobile {
            justify-content: center;
            position: relative;
            z-index: 10;
        }
        
        .table-bordered {
            border: 2px solid #dee2e6 !important;
        }
        
        .table-bordered th,
        .table-bordered td {
            border: 1px solid #dee2e6 !important;
        }
        
        .table-bordered thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6 !important;
        }
        
        /* Enhanced Mobile Table Scrolling */
        .mobile-table-container {
            position: relative;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: #007bff #f8f9fa;
        }
        
        /* Force remove all table background colors to eliminate whitish/gray lines */
        .table tbody tr,
        .table-striped tbody tr,
        .table-striped > tbody > tr:nth-of-type(odd),
        .table-striped > tbody > tr:nth-of-type(even),
        .table > tbody > tr,
        .table tbody tr td,
        .table tbody tr th,
        .table-striped tbody tr td,
        .table-striped tbody tr th,
        .table-striped > tbody > tr:nth-of-type(odd) > td,
        .table-striped > tbody > tr:nth-of-type(odd) > th,
        .table-striped > tbody > tr:nth-of-type(even) > td,
        .table-striped > tbody > tr:nth-of-type(even) > th {
            background-color: transparent !important;
            background-image: none !important;
        }
        
        .table-hover > tbody > tr:hover,
        .table-hover > tbody > tr:hover > td,
        .table-hover > tbody > tr:hover > th {
            background-color: #f8f9fa !important;
        }
        
        .mobile-table-container::-webkit-scrollbar {
            height: 8px;
        }
        
        .mobile-table-container::-webkit-scrollbar-track {
            background: #f8f9fa;
            border-radius: 4px;
        }
        
        .mobile-table-container::-webkit-scrollbar-thumb {
            background: #007bff;
            border-radius: 4px;
        }
        
        .mobile-table-container::-webkit-scrollbar-thumb:hover {
            background: #0056b3;
        }
        
        .mobile-scroll-indicator {
            position: absolute;
            top: 0;
            right: 0;
            background: linear-gradient(to left, rgba(255,255,255,0.9), transparent);
            width: 30px;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }
        
        @media (max-width: 768px) {
            .mobile-table-container table {
                min-width: 800px;
            }
            
            .mobile-scroll-hint {
                background: #e3f2fd;
                color: #1976d2;
                padding: 8px 12px;
                border-radius: 4px;
                font-size: 0.875rem;
                border-left: 3px solid #2196f3;
            }
        }
        
        /* Ensure all three buttons are visible within column bounds on mobile */
        @media (max-width: 768px) {
            .table-compact td:last-child {
                overflow: visible;
                position: relative;
                width: 100px !important;
                min-width: 100px !important;
            }
            
            .table-compact .btn-group-mobile {
                width: 100%;
                max-width: 100px;
                justify-content: space-between;
                flex-wrap: nowrap;
                gap: 1px;
            }
            
            .table-compact .btn-group-mobile .btn {
                flex: 1;
                min-width: 30px !important;
                max-width: 32px !important;
                padding: 0.15rem 0.2rem !important;
                margin: 0 !important;
            }
        }

        /* Floating admin font controls */
        .admin-font-controls {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1100;
            background: rgba(255,255,255,0.95);
            border: 1px solid #e9ecef;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 8px;
        }
        .admin-font-controls button {
            border: 1px solid #ced4da;
            background: #fff;
            color: #343a40;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .admin-font-controls .scale-label {
            min-width: 40px;
            text-align: center;
            font-weight: 600;
            color: #495057;
        }
                 .admin-header {
             background: white;
             padding: 15px 30px;
             border-radius: 10px;
             box-shadow: 0 2px 10px rgba(0,0,0,0.1);
             margin-bottom: 30px;
             display: flex;
             justify-content: space-between;
             align-items: center;
         }
        
        .admin-header h1 {
            margin: 0;
            color: var(--primary-color);
            font-size: 2rem;
        }
        
        .admin-content {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px;
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
        }
        
        .stats-card {
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .stats-card.success {
            background: linear-gradient(135deg, var(--success-color), #229954);
            box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
        }
        
        .stats-card.warning {
            background: linear-gradient(135deg, var(--warning-color), #e67e22);
            box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
        }
        
        .stats-card.danger {
            background: linear-gradient(135deg, var(--danger-color), #c0392b);
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }
        
        .stats-card.info {
            background: linear-gradient(135deg, #17a2b8, #138496);
            box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
        }
        
        .stats-card.secondary {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        }
        
        .stats-card.dark {
            background: linear-gradient(135deg, #343a40, #212529);
            box-shadow: 0 4px 15px rgba(52, 58, 64, 0.3);
        }
        
        .stats-card.light {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            color: #495057;
            box-shadow: 0 4px 15px rgba(248, 249, 250, 0.3);
        }
        
        .stats-card h3 {
            font-size: 2.5rem;
            margin: 0;
            font-weight: bold;
        }
        
        .stats-card p {
            margin: 5px 0 0 0;
            opacity: 0.9;
        }
        
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .btn-admin {
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
                 .user-dropdown {
             position: relative;
         }
         
         .user-dropdown .dropdown-menu {
             border: none;
             box-shadow: 0 4px 15px rgba(0,0,0,0.1);
             border-radius: 10px;
         }
         
         /* Profile Icon Styles */
         .profile-icon-container {
             display: flex;
             align-items: center;
             gap: 10px;
         }
         
         .profile-icon-wrapper {
             position: relative;
             display: inline-block;
         }
         
         .profile-icon {
             font-size: 2.5rem;
             color: var(--primary-color);
             transition: all 0.3s ease;
         }
         
         .profile-icon:hover {
             color: var(--secondary-color);
             transform: scale(1.05);
         }
         
         .online-indicator {
             position: absolute;
             bottom: 2px;
             right: 2px;
             width: 12px;
             height: 12px;
             background-color: #27ae60;
             border: 2px solid white;
             border-radius: 50%;
             box-shadow: 0 2px 4px rgba(0,0,0,0.2);
             animation: pulse 2s infinite;
         }
         
         @keyframes pulse {
             0% {
                 box-shadow: 0 0 0 0 rgba(39, 174, 96, 0.7);
             }
             70% {
                 box-shadow: 0 0 0 10px rgba(39, 174, 96, 0);
             }
             100% {
                 box-shadow: 0 0 0 0 rgba(39, 174, 96, 0);
             }
         }
         
         .profile-dropdown-toggle {
             color: var(--primary-color);
             text-decoration: none;
             font-weight: 500;
             padding: 0;
             border: none;
             background: none;
         }
         
         .profile-dropdown-toggle:hover,
         .profile-dropdown-toggle:focus {
             color: var(--secondary-color);
             text-decoration: none;
             box-shadow: none;
         }
         
         .user-name {
             font-size: 1rem;
             font-weight: 500;
         }
         
         .dropdown-header {
             padding: 15px 20px;
             background-color: #f8f9fa;
             border-bottom: 1px solid #e9ecef;
         }
         
         .dropdown-header .profile-icon {
             font-size: 2rem;
         }
         
         .dropdown-header .online-indicator {
             width: 10px;
             height: 10px;
         }
        
        /* Badge styling for white sidebar */
        .admin-sidebar .badge {
            background-color: var(--secondary-color) !important;
            color: white !important;
        }
        
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--primary-color);
            font-size: 1.5rem;
        }
        
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            
            .admin-sidebar.show {
                transform: translateX(0);
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .sidebar-toggle {
                display: block;
            }
            
            /* Make header sticky on small screens */
            .admin-header {
                position: sticky;
                top: 0;
                z-index: 1100;
                padding: 10px 15px;
            }
            .admin-header h1 { font-size: 1.25rem; }
            .user-name { display: none; }
            
            /* Utilities to stack elements on mobile */
            .mobile-stack > * {
                width: 100% !important;
                margin-bottom: 10px !important;
            }
            .btn-group-mobile .btn {
                width: 100% !important;
                margin-bottom: 10px !important;
            }
        }
        
        /* Extra small buttons for mobile action buttons */
        .btn-xs {
            padding: 0.25rem 0.4rem;
            font-size: 0.75rem;
            line-height: 1.2;
            border-radius: 0.2rem;
            min-width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Icon-only buttons for very compact display */
        .btn-icon-only {
            padding: 0.2rem !important;
            width: 28px !important;
            min-width: 28px !important;
            max-width: 28px !important;
        }
        
        /* Mobile button group styling */
        .btn-group-mobile {
            white-space: nowrap;
        }
        
        .btn-group-mobile .btn {
            margin-right: 2px !important;
        }
        
        @media (max-width: 576px) {
            .btn-group-mobile .btn {
                padding: 0.2rem 0.3rem;
                font-size: 0.7rem;
                min-width: 24px;
                height: 24px;
            }
            
            .btn-icon-only {
                width: 24px !important;
                min-width: 24px !important;
                max-width: 24px !important;
                padding: 0.15rem !important;
            }
        }
        
        /* Sidebar overlay for mobile */
        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 999; /* below sidebar (1000) */
            display: none;
        }
        .sidebar-overlay.show {
            display: block;
        }
        
        /* Prevent body scroll when sidebar is open - but allow vertical scroll on main content */
        body.no-scroll {
            overflow-x: hidden;
        }
        
        /* Ensure proper scrolling on mobile devices */
        @media (max-width: 768px) {
            body {
                overflow-x: hidden;
                -webkit-overflow-scrolling: touch;
            }
            
            .admin-main {
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
                height: 100vh;
                padding-bottom: 80px; /* Extra space for mobile navigation */
            }
            
            /* Ensure content can scroll properly */
            .admin-content {
                min-height: calc(100vh - 200px);
                overflow-y: visible;
            }
        }
    </style>
</head>
<body>
    @stack('styles')
    @stack('scripts')

    <!-- Admin Sidebar -->
    <nav class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <div class="d-flex align-items-center mb-2">
                <img src="{{ asset('assets/images/Eminent-LOGO-No-BG.png') }}" alt="Eminent Car Dealership" height="35" class="me-2">
            </div>
            <h3><i class="fas fa-cog"></i> Admin Panel</h3>
        </div>
        
        <ul class="nav flex-column">
            {{-- <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li> --}}
            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/vehicles*') ? 'active' : '' }}" href="{{ route('admin.vehicles.index') }}">
                    <i class="fas fa-car"></i> Vehicles
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/customers*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                    <i class="fas fa-users"></i> Customers
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/sales*') ? 'active' : '' }}" href="{{ route('admin.sales.index') }}">
                    <i class="fas fa-chart-line"></i> Sales
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/customer-orders*') ? 'active' : '' }}" href="{{ route('admin.customer-orders.index') }}">
                    <i class="fas fa-shopping-cart"></i> Customer Orders
                    @php
                        $pendingOrdersCount = \App\Models\CustomerOrder::where('status', 'pending')->count();
                    @endphp
                    @if($pendingOrdersCount > 0)
                        <span class="badge bg-warning ms-2">{{ $pendingOrdersCount }}</span>
                    @endif
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/content*') ? 'active' : '' }}" href="{{ route('admin.content.index') }}">
                    <i class="fas fa-file-alt"></i> Content
                </a>
            </li>
            
            {{--
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/hero-sliders*') ? 'active' : '' }}" href="{{ route('admin.hero-sliders.index') }}">
                    <i class="fas fa-images"></i> Hero Sliders
                </a>
            </li>
            --}}
            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/about-us*') ? 'active' : '' }}" href="{{ route('admin.about-us.index') }}">
                    <i class="fas fa-info-circle"></i> About Us
                </a>
            </li>
            
            {{-- <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/blog*') ? 'active' : '' }}" href="{{ route('admin.blog.index') }}">
                    <i class="fas fa-blog"></i> Blog Posts
                </a>
            </li> --}}
            

            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/contact-messages*') ? 'active' : '' }}" href="{{ route('admin.contact-messages.index') }}">
                    <i class="fas fa-envelope"></i> Contact Messages
                    @php
                        $newMessagesCount = \App\Models\ContactMessage::where('status', 'new')->count();
                    @endphp
                    @if($newMessagesCount > 0)
                        <span class="badge bg-danger ms-2">{{ $newMessagesCount }}</span>
                    @endif
                </a>
            </li>
            

            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/settings*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </li>
            
            {{--
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/system-info*') ? 'active' : '' }}" href="{{ route('admin.system.info') }}">
                    <i class="fas fa-server"></i> System Info
                </a>
            </li>
            --}}
            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/activity-log*') ? 'active' : '' }}" href="{{ route('admin.activity.log') }}">
                    <i class="fas fa-history"></i> Activity Log
                </a>
            </li>
            
            <li class="nav-item mt-4">
                <a class="nav-link" href="{{ url('/') }}">
                    <i class="fas fa-home"></i> Back to Site
                </a>
            </li>
        </ul>
    </nav>
    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content -->
    <div class="admin-main">
        <!-- Header -->
        <div class="admin-header">
                         <div class="d-flex align-items-center">
                 <button class="sidebar-toggle me-3" id="sidebarToggle">
                     <i class="fas fa-bars"></i>
                 </button>
                 <h1 class="mb-0">@yield('title', 'Admin Panel')</h1>
             </div>
            
            <div class="user-dropdown">
                <button class="btn btn-link dropdown-toggle profile-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="profile-icon-container">
                        <div class="profile-icon-wrapper">
                            <i class="fas fa-user-circle profile-icon"></i>
                            <div class="online-indicator"></div>
                        </div>
                        <span class="user-name">{{ auth()->user()->name ?? 'Admin' }}</span>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="dropdown-header">
                        <div class="d-flex align-items-center">
                            <div class="profile-icon-wrapper me-2">
                                <i class="fas fa-user-circle profile-icon"></i>
                                <div class="online-indicator"></div>
                            </div>
                            <div>
                                <div class="fw-bold">{{ auth()->user()->name ?? 'Admin' }}</div>
                                <small class="text-muted">Online</small>
                            </div>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('admin.profile') }}"><i class="fas fa-user-edit"></i> Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item" href="{{ route('admin.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a></li>
                </ul>
            </div>
        </div>

        <!-- Content -->
        <div class="admin-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Admin Font Controls -->
    <div class="admin-font-controls" id="adminFontControls" title="Adjust admin font size">
        <button type="button" id="fontDec" aria-label="Decrease font size">−</button>
        <span class="scale-label" id="fontScaleLabel">100%</span>
        <button type="button" id="fontInc" aria-label="Increase font size">+</button>
    </div>

    <!-- Logout Form -->
                        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const willShow = !sidebar.classList.contains('show');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show', willShow);
            document.body.classList.toggle('no-scroll', willShow);
        });

        // Close sidebar when clicking on overlay
        document.getElementById('sidebarOverlay').addEventListener('click', function() {
            const sidebar = document.getElementById('adminSidebar');
            this.classList.remove('show');
            sidebar.classList.remove('show');
            document.body.classList.remove('no-scroll');
        });

        // Auto-close sidebar when a nav link is tapped on mobile
        Array.from(document.querySelectorAll('.admin-sidebar .nav-link')).forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    const sidebar = document.getElementById('adminSidebar');
                    const overlay = document.getElementById('sidebarOverlay');
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                    document.body.classList.remove('no-scroll');
                    
                    // Ensure scrolling is re-enabled
                    document.body.style.overflow = '';
                    document.documentElement.style.overflow = '';
                }
            });
        });

        // Fix for mobile scroll issues - ensure proper touch scrolling
        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            document.addEventListener('DOMContentLoaded', function() {
                // Enable momentum scrolling on iOS
                document.body.style.webkitOverflowScrolling = 'touch';
                
                // Prevent zoom on input focus (common mobile issue)
                const viewport = document.querySelector('meta[name=viewport]');
                if (viewport) {
                    viewport.setAttribute('content', 'width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no');
                }
            });
        }

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
    
    <script>
    (function() {
        const STORAGE_KEY = 'adminFontScale';
        const MIN = 0.8, MAX = 1.4, STEP = 0.1;
        const htmlEl = document.documentElement;
        const label = document.getElementById('fontScaleLabel');
        const btnInc = document.getElementById('fontInc');
        const btnDec = document.getElementById('fontDec');

        function getScale() {
            const saved = localStorage.getItem(STORAGE_KEY);
            const num = saved ? parseFloat(saved) : 1;
            if (Number.isNaN(num)) return 1;
            return Math.min(MAX, Math.max(MIN, num));
        }
        function setScale(val) {
            const clamped = Math.min(MAX, Math.max(MIN, Math.round(val * 10) / 10));
            htmlEl.style.setProperty('--admin-font-scale', clamped);
            localStorage.setItem(STORAGE_KEY, clamped);
            label.textContent = Math.round(clamped * 100) + '%';
        }
        // Initialize
        setScale(getScale());
        btnInc.addEventListener('click', function(){ setScale(getScale() + STEP); });
        btnDec.addEventListener('click', function(){ setScale(getScale() - STEP); });
    })();
    </script>

    @yield('scripts')
    @stack('scripts')
</body>
</html>
