<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* I've included the necessary CSS from your style.css file here for simplicity */
        :root {
            --sidebar-bg-color: #176b87;
            --main-content-bg: #f0f2f5;
            --card-border-color: rgba(0, 0, 0, 0.05);
            --shadow-color: rgba(0, 0, 0, 0.075);
            --sidebar-width: 300px;
            --inactive-item-text: #b0cee1;
            --active-item-bg: #e8ebf0;
            --active-item-text: #000000;
            --dashboard-item-bg: #b4d4ff;
            --admin-info-bg: #e8ebf0;
            --admin-info-text: #000000;
        }
        body {
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--main-content-bg);
        }
        #wrapper { display: flex; flex-direction: row; }
        #sidebar-wrapper {
            min-height: 100vh;
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg-color);
            color: var(--inactive-item-text);
            transition: margin .25s ease-out;
            display: flex;
            flex-direction: column;
        }
        @media(min-width: 768px) {
            #sidebar-wrapper { margin-left: 0; }
            #page-content-wrapper {
                min-width: 0;
                width: 100%;
            }
        }
        .sidebar-heading-top {
            padding: 1rem 1.5rem;
            font-size: 1.2rem;
            color: #fff;
            border-bottom: 1px solid #3d6b7f;
        }
        .logo-circle-placeholder {
            width: 45px;
            height: 45px;
            background-color: #fff;
            border-radius: 50%;
        }
        .list-group { flex-grow: 1; }
        .list-group-item {
            border: none;
            padding: 0.75rem 1.5rem;
            color: var(--inactive-item-text);
            background-color: transparent;
            text-decoration: none;
        }
        .list-group-item.sidebar-item-active {
            color: var(--active-item-text) !important;
            background-color: var(--active-item-bg) !important;
            border-left: 3px solid #000;
            font-weight: 500;
        }
        #page-content-wrapper {
            width: 100%;
            background-color: var(--main-content-bg);
            padding: 2.5rem;
        }
        .page-title {
            color: #343a40;
            font-weight: 700;
        }
        .card {
            border-radius: 0.75rem;
            border: none;
            box-shadow: 0 0.125rem 0.25rem var(--shadow-color);
        }
        .welcome-card {
            background-color: var(--dashboard-item-bg);
        }
        /* Styles for the new admin area */
        .sidebar-admin-area {
            margin-top: auto;
            position: relative;
            padding: 1rem;
        }
        .sidebar-footer-admin {
            padding: 0.75rem 1.2rem;
            background-color: var(--admin-info-bg);
            border-radius: 15px;
            color: var(--admin-info-text);
            cursor: pointer;
        }
        .admin-avatar-circle {
            width: 40px; height: 40px; background-color: #dde2eb; border-radius: 50%;
        }
        .sidebar-dropdown-menu {
            position: absolute;
            bottom: calc(100% + 8px);
            left: 1rem;
            right: 1rem;
            background-color: var(--admin-info-bg);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 -4px 10px rgba(0,0,0,0.1);
            z-index: 20;
        }
        .sidebar-dropdown-menu .list-group-item {
            padding: 0.8rem 1.2rem;
            color: var(--admin-info-text);
            background-color: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        .sidebar-dropdown-menu .list-group-item:last-child { border-bottom: none; }
        .sidebar-dropdown-menu .list-group-item:hover { background-color: rgba(0,0,0,0.05); }
        .sidebar-dropdown-menu .btn-logout {
            background: none;
            border: none;
            padding: 0;
            color: inherit;
            text-align: left;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="border-end" id="sidebar-wrapper">
            <div class="sidebar-heading-top">
                <div class="d-flex align-items-center">
                    <div class="logo-circle-placeholder me-2"></div>
                    <span class="text-white fw-bold">Perpustakaan<br>Nama Sekolah</span>
                </div>
            </div>
            <div class="list-group list-group-flush mt-3">
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action sidebar-item-active"><i class="bi bi-list me-2"></i> Dashboard</a>
                <a href="#" class="list-group-item list-group-item-action text-white"><i class="bi bi-book me-2"></i> Book Management</a>
                <a href="{{ route('users.create') }}" class="list-group-item list-group-item-action text-white"><i class="bi bi-person me-2"></i> User Management</a>
            </div>

            <!-- Admin Area with Logout -->
            <div class="sidebar-admin-area">
                <div class="sidebar-dropdown-menu collapse" id="adminDropdownMenu">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <a href="#" class="d-flex align-items-center text-dark text-decoration-none py-1">
                                <i class="bi bi-person-circle me-2"></i> View Profile
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="#" class="d-flex align-items-center text-dark text-decoration-none py-1">
                                <i class="bi bi-gear me-2"></i> Settings
                            </a>
                        </li>
                        <li class="list-group-item">
                            {{-- This is the secure logout form --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn-logout d-flex align-items-center text-dark text-decoration-none py-1">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-footer-admin">
                    <div class="d-flex align-items-center justify-content-between w-100" data-bs-toggle="collapse" data-bs-target="#adminDropdownMenu" aria-expanded="false" aria-controls="adminDropdownMenu">
                        <div class="d-flex align-items-center">
                            @auth
                                @if (Auth::user()->foto)
                                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Profile Photo" class="admin-avatar-circle me-2" style="object-fit: cover;">
                                @else
                                    <div class="admin-avatar-circle me-2"></div>
                                @endif
                                <div>
                                    <div class="text-dark fw-bold">{{ Auth::user()->nama }}</div>
                                    <small class="text-muted">Admin Perpustakaan</small>
                                </div>
                            @endauth
                        </div>
                        <i class="bi bi-chevron-down text-dark collapse-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <div class="container-fluid py-4">
                <h1 class="page-title mb-4">Dashboard</h1>
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="card shadow-sm mb-4 welcome-card">
                    <div class="card-body p-4">
                         <h5 class="card-title mb-0">Welcome to the Dashboard!</h5>
                         <p class="card-text text-muted mb-0">Select an option from the sidebar to get started.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            <div class="card-body text-center">
                                <i class="bi bi-person-plus-fill fs-1 text-primary"></i>
                                <h5 class="card-title mt-3">Add New User</h5>
                                <p class="card-text text-muted">Add a new student or admin to the system.</p>
                                <a href="{{ route('users.create') }}" class="btn btn-primary">Create User</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // This JavaScript is from your footer.php to control the admin dropdown
        var adminDropdownToggleElement = document.getElementById('adminDropdownMenu');
        var adminCollapseIcon = document.querySelector('.sidebar-footer-admin .collapse-icon');

        if (adminDropdownToggleElement && adminCollapseIcon) {
            adminDropdownToggleElement.addEventListener('show.bs.collapse', function() {
                adminCollapseIcon.classList.remove('bi-chevron-down');
                adminCollapseIcon.classList.add('bi-chevron-up');
            });
            adminDropdownToggleElement.addEventListener('hide.bs.collapse', function() {
                adminCollapseIcon.classList.remove('bi-chevron-up');
                adminCollapseIcon.classList.add('bi-chevron-down');
            });
        }
    </script>
</body>
</html>
