<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Library Manager'))</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    <!-- Custom CSS -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet"> 

    <!-- Custom CSS -->
    <style>
        /* Basic sidebar styles */
        #sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #2c3e50;
            transition: all 0.3s;
            z-index: 1000;
        }
        
        #sidebar.collapsed {
            width: 70px;
        }
        
        #content-wrapper {
            margin-left: 250px;
            transition: all 0.3s;
        }
        
        #content-wrapper.sidebar-collapsed {
            margin-left: 70px;
        }
        
        @media (max-width: 991.98px) {
            #sidebar {
                width: 250px;
                left: -250px;
            }
            
            #sidebar.show {
                left: 0;
            }
            
            #content-wrapper {
                margin-left: 0;
            }
        }
    </style>

    <!-- Meta tag for dynamic JS route -->
    <meta name="js-route-products-download-error-report" content="{{ route('products.import-export.download.error.report', ['fileName' => '__FILENAME__PLACEHOLDER__']) }}">

    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav id="sidebar" class="{{ session('sidebar_collapsed') ? 'collapsed' : '' }}">
        <div class="p-3">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-white text-decoration-none">
                <i class="fas fa-book-open fs-4"></i>
                <span class="ms-2 sidebar-brand-text h5 mb-0">Library Manager</span>
            </a>
        </div>
        <hr class="text-white-50">
        <ul class="nav flex-column px-2">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            @can('manage users')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="nav-icon fas fa-users"></i>
                    <span class="nav-text">Users</span>
                </a>
            </li>
            @endcan

            @can('manage products')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                    <i class="nav-icon fas fa-boxes"></i>
                    <span class="nav-text">Products</span>
                </a>
            </li>
            @endcan

            @can('manage clients')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}" href="{{ route('clients.index') }}">
                    <i class="nav-icon fas fa-user-friends"></i>
                    <span class="nav-text">Clients</span>
                </a>
            </li>
            @endcan

            @can('manage sales')
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="nav-icon fas fa-shopping-cart"></i>
                    <span class="nav-text">Sales</span>
                </a>
            </li>
            @endcan

            @can('manage attendance')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}" href="{{ route('attendance.index') }}">
                    <i class="nav-icon fas fa-clock"></i>
                    <span class="nav-text">Attendance</span>
                </a>
            </li>
            @endcan

            @can('manage overtime requests')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('overtime.requests.*') ? 'active' : '' }}" href="{{ route('overtime.requests.index') }}">
                    <i class="nav-icon fas fa-clock"></i>
                    <span class="nav-text">Overtime Requests</span>
                </a>
            </li>
            @endcan

            @can('view reports')
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="nav-icon fas fa-chart-line"></i>
                    <span class="nav-text">Reports</span>
                </a>
            </li>
            @endcan

            @can('manage roles')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}" href="{{ route('roles.index') }}">
                    <i class="nav-icon fas fa-user-tag"></i>
                    <span class="nav-link-text ms-1">Roles</span>
                </a>
            </li>
            @endcan
        </ul>
    </nav>

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="{{ session('sidebar_collapsed') ? 'sidebar-collapsed' : '' }}">
        <!-- Topbar -->
        <nav id="topbar" class="d-flex justify-content-between align-items-center p-3 bg-white shadow-sm">
            <div class="d-flex align-items-center">
                <button class="btn d-lg-none me-2" id="sidebarToggleMobile">
                    <i class="fas fa-bars"></i>
                </button>
                <button class="btn d-none d-lg-block me-2" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="mb-0">@yield('title', 'Dashboard')</h5>
            </div>
            <div class="dropdown">
                <a class="dropdown-toggle text-decoration-none text-dark" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="p-4">
            @yield('content')
        </main>
    </div>

    <!-- Scripts - Load everything at the bottom -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <script>
        // Global CSRF setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function () {
            // Toggle sidebar on desktop
            $('#sidebarToggle').on('click', function () {
                const $sidebar = $('#sidebar');
                const $contentWrapper = $('#content-wrapper');
                const isCollapsed = $sidebar.hasClass('collapsed');

                $sidebar.toggleClass('collapsed', !isCollapsed);
                $contentWrapper.toggleClass('sidebar-collapsed', !isCollapsed);

                // Save preference in session via AJAX
                fetch("{{ route('sidebar.toggle') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ collapsed: !isCollapsed })
                }).catch(err => console.error('Sidebar toggle error:', err));
            });

            // Mobile sidebar toggle
            $('#sidebarToggleMobile').on('click', function () {
                $('#sidebar').addClass('show');
            });

            // Close sidebar when clicking outside on mobile
            $(document).on('click', function (e) {
                if ($(window).width() < 992) {
                    if (!$(e.target).closest('#sidebar, #sidebarToggleMobile').length) {
                        $('#sidebar').removeClass('show');
                    }
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>