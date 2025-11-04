<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMS Dashboard - Unique</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <style>
        :root {
            --primary-color: #3b82f6; /* Blue for primary actions */
            --sidebar-bg: #1f2937; /* Dark Slate Gray */
            --sidebar-hover: #374151; /* Lighter on hover */
            --content-bg: #f8f9fa; /* Very Light Gray */
            --text-color: #e5e7eb; /* Light text for sidebar */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--content-bg);
            margin: 0;
            padding: 0;
        }

        /* --- Top Navbar Styling --- */
        .navbar-custom {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
        }

        /* --- Sidebar Styling (PC View) --- */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            color: var(--text-color);
            transition: all 0.3s;
        }
        .sidebar-logo {
            padding: 20px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--primary-color);
        }
        .sidebar .nav-link {
            color: var(--text-color);
            padding: 10px 15px;
            margin: 5px 0;
            border-radius: 6px;
            transition: background-color 0.2s, color 0.2s;
            display: flex;
            align-items: center;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: var(--sidebar-hover);
            color: #ffffff;
        }
        .sidebar .nav-link i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }
        /* Style for sub-links */
        .sidebar .collapse-item {
            padding: 8px 15px 8px 45px; /* Added padding-left for indentation */
            color: var(--text-color);
            display: block;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        .sidebar .collapse-item:hover, .sidebar .collapse-item.active {
            background-color: var(--sidebar-hover);
            color: #ffffff;
            border-radius: 6px;
        }

        /* --- Offcanvas (Mobile View) --- */
        .offcanvas-start {
            background-color: var(--sidebar-bg);
            color: var(--text-color);
        }
        .offcanvas-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .offcanvas-title {
            color: var(--primary-color);
            font-weight: 700;
        }
        .offcanvas-body .nav-link {
            color: var(--text-color);
        }
        .offcanvas-body .collapse-item {
            padding: 8px 15px 8px 45px; /* Added padding-left for indentation */
            color: var(--text-color);
            display: block;
            text-decoration: none;
        }
        .offcanvas-body .collapse-item:hover, .offcanvas-body .collapse-item.active {
            background-color: var(--sidebar-hover);
            color: #ffffff;
            border-radius: 6px;
        }
        
        /* --- Content Area --- */
        .content {
            padding: 30px;
            flex-grow: 1;
            min-height: 100vh;
        }
        
        /* User/Auth Dropdown Styling */
        .user-avatar {
            border: 2px solid var(--primary-color);
            box-shadow: 0 0 5px rgba(59, 130, 246, 0.5);
        }
        .user-info-text {
            color: #4b5563; /* Darker text for username */
            font-weight: 600;
        }
        /* Added style for the dropdown caret icon */
        .nav-link.collapsed .fa-angle-down {
            transform: rotate(-90deg);
        }
        .nav-link .fa-angle-down {
            transition: transform 0.3s ease;
            margin-left: auto; /* Push it to the right */
        }
    </style>
</head>
<body>
    
    <div class="d-flex">
        @auth
        <div class="sidebar d-none d-md-block flex-shrink-0">
            <div class="sidebar-logo">
                IMS <span class="text-white fw-light">Admin</span>
            </div>
            <ul class="nav flex-column p-3">
                <li class="nav-item mb-1">
                    <a href="{{ route('dashboard') }}" class="nav-link @if(request()->routeIs('dashboard')) active @endif">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item mb-1">
                    <a class="nav-link collapsed" data-bs-toggle="collapse" href="#itemsCollapsePC" role="button" aria-expanded="false" aria-controls="itemsCollapsePC">
                        <i class="fas fa-box-open"></i> Items <i class="fas fa-angle-down ms-auto"></i>
                    </a>
                    <div class="collapse" id="itemsCollapsePC">
                        <a href="{{ route('items.create') }}" class="collapse-item">Add Item</a>
                        <a href="{{ route('items.index') }}" class="collapse-item @if(request()->routeIs('items.index')) active @endif">All Items</a>
                     
                    </div>
                </li>

                <li class="nav-item mb-1">
                    <a class="nav-link collapsed" data-bs-toggle="collapse" href="#salesCollapsePC" role="button" aria-expanded="false" aria-controls="salesCollapsePC">
                        <i class="fas fa-chart-line"></i> Sales <i class="fas fa-angle-down ms-auto"></i>
                    </a>
                    <div class="collapse" id="salesCollapsePC">
                             <a href="{{ route('sales.create') }}" class="collapse-item">Add Sell</a>
                        <a href="{{ route('sales.index') }}" class="collapse-item @if(request()->routeIs('sales.index')) active @endif">All Sales</a>
                   
                    </div>
                </li>

                <li class="nav-item mb-1">
                    <a class="nav-link collapsed" data-bs-toggle="collapse" href="#companyCollapsePC" role="button" aria-expanded="false" aria-controls="companyCollapsePC">
                        <i class="fas fa-building"></i> Company List <i class="fas fa-angle-down ms-auto"></i>
                    </a>
                    <div class="collapse @if(request()->routeIs('companies.userList') || request()->routeIs('companies.create')) show @endif" id="companyCollapsePC">
                        <a href="{{ route('companies.userList') }}" class="collapse-item @if(request()->routeIs('companies.userList')) active @endif">All Companies</a>
                        <a href="{{ route('companies.create') }}" class="collapse-item @if(request()->routeIs('companies.create')) active @endif">Create Company</a>
                    </div>
                </li>

                <li class="nav-item mb-1">
                    <a href="{{route ('company_user_requests.index')}}" class="nav-link @if(request()->routeIs('company_user_requests.index')) active @endif">
                        <i class="fas fa-handshake"></i> Pending Request
                    </a>
                </li>
            </ul>
        </div>

        <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="sidebarOffcanvasLabel">IMS Menu</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body p-0">
                <ul class="nav flex-column p-3">
                    <li class="nav-item mb-1">
                        <a href="{{ route('dashboard') }}" class="nav-link @if(request()->routeIs('dashboard')) active @endif">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a class="nav-link collapsed" data-bs-toggle="collapse" href="#itemsCollapseMobile" role="button" aria-expanded="false" aria-controls="itemsCollapseMobile">
                            <i class="fas fa-box-open"></i> Items <i class="fas fa-angle-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="itemsCollapseMobile">
                            <a href="{{ route('items.index') }}" class="collapse-item @if(request()->routeIs('items.index')) active @endif">All Items</a>
                            <a href="{{ route('items.create') }}" class="collapse-item">Add Item</a>
                        </div>
                    </li>

                    <li class="nav-item mb-1">
                        <a class="nav-link collapsed" data-bs-toggle="collapse" href="#salesCollapseMobile" role="button" aria-expanded="false" aria-controls="salesCollapseMobile">
                            <i class="fas fa-chart-line"></i> Sales <i class="fas fa-angle-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="salesCollapseMobile">
                            <a href="{{ route('sales.index') }}" class="collapse-item @if(request()->routeIs('sales.index')) active @endif">All Sales</a>
                            <a href="{{ route('sales.create') }}" class="collapse-item">Add Sell</a>
                        </div>
                    </li>

                    <li class="nav-item mb-1">
                        <a class="nav-link collapsed" data-bs-toggle="collapse" href="#companyCollapseMobile" role="button" aria-expanded="false" aria-controls="companyCollapseMobile">
                            <i class="fas fa-building"></i> Company List <i class="fas fa-angle-down ms-auto"></i>
                        </a>
                        <div class="collapse @if(request()->routeIs('companies.userList') || request()->routeIs('companies.create')) show @endif" id="companyCollapseMobile">
                            <a href="{{ route('companies.userList') }}" class="collapse-item @if(request()->routeIs('companies.userList')) active @endif">All Companies</a>
                            <a href="{{ route('companies.create') }}" class="collapse-item @if(request()->routeIs('companies.create')) active @endif">Create Company</a>
                        </div>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('company_user_requests.index') }}" class="nav-link @if(request()->routeIs('company_user_requests.index')) active @endif">
                            <i class="fas fa-handshake"></i> Pending Request
                        </a>
                    </li>

                    <li class="nav-item mb-1 mt-3 border-top pt-2">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100 btn-sm">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
        @endauth

        <main class="content flex-grow-1">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>