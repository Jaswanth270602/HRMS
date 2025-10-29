<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AGDP HRMS') - AGDP Fintech</title>
    
    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    @stack('styles')
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        @auth
        <nav id="sidebar" class="sidebar">
            <div class="sidebar-header">
                <h4>AGDP HRMS</h4>
                <small class="text-muted">Fintech Private Limited</small>
            </div>

            <ul class="list-unstyled components">
                <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}">
                    <a href="{{ route('attendance.index') }}">
                        <i class="bi bi-clock-history"></i> Attendance
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('leaves.*') && !request()->routeIs('leaves.pending') ? 'active' : '' }}">
                    <a href="{{ route('leaves.index') }}">
                        <i class="bi bi-calendar-x"></i> Leaves
                    </a>
                </li>
                
                @if(auth()->user()->isAdmin())
                <li class="{{ request()->routeIs('leaves.pending') ? 'active' : '' }}">
                    <a href="{{ route('leaves.pending') }}">
                        <i class="bi bi-hourglass-split"></i> Pending Leaves
                        @php
                            $pendingCount = \App\Models\Leave::where('status', 'pending')->count();
                        @endphp
                        @if($pendingCount > 0)
                            <span class="badge bg-danger ms-2">{{ $pendingCount }}</span>
                        @endif
                    </a>
                </li>
                @endif
                
                @if(auth()->user()->isAdmin())
                <li class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">
                    <a href="{{ route('employees.index') }}">
                        <i class="bi bi-people"></i> Employees
                    </a>
                </li>
                @endif
                
                <li class="{{ request()->routeIs('payroll.*') ? 'active' : '' }}">
                    <a href="{{ route('payroll.my-payslips') }}">
                        <i class="bi bi-wallet2"></i> Payroll
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('documents.*') ? 'active' : '' }}">
                    <a href="{{ route('documents.index') }}">
                        <i class="bi bi-file-earmark-text"></i> Documents
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">
                        @if(auth()->user()->profile_picture)
                            <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="Profile">
                        @else
                            <div class="avatar-placeholder">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        @endif
                    </div>
                    <div class="user-details">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small class="d-block text-muted">{{ auth()->user()->designation ?? 'Employee' }}</small>
                        <span class="badge bg-{{ auth()->user()->isAdmin() ? 'danger' : 'primary' }} mt-1">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </div>
            </div>
        </nav>
        @endauth

        <!-- Main Content -->
        <div id="content" class="@auth content-with-sidebar @endauth">
            @auth
            <!-- Top Navigation Bar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-light">
                        <i class="bi bi-list"></i>
                    </button>

                    <div class="ms-auto d-flex align-items-center">
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="bi bi-person"></i> My Profile</a></li>
                                @if(auth()->user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('payroll.settings') }}"><i class="bi bi-gear"></i> Company Settings</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
            @endauth

            <!-- Page Content -->
            <div class="container-fluid p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Sidebar toggle
        $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });
        });

        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    </script>
    @stack('scripts')
</body>
</html>

