<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - KursusKu')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --pink:       #d6336c;
            --pink-dark:  #b02a5b;
            --pink-light: #fce7f3;
            --pink-bg:    #fdf2f8;
            --ink:        #111827;
            --muted:      #6b7280;
            --line:       #f3e8ee;
        }
        * { box-sizing: border-box; }
        body {
            background-color: var(--pink-bg);
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
        }

        /* ===== NAVBAR PUTIH ===== */
        .navbar-custom {
            background-color: #fff;
            border-bottom: 1px solid var(--line);
            padding: 14px 0;
        }
        .brand-wrap { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .brand-logo {
            width: 34px; height: 34px; border-radius: 8px;
            background: var(--pink); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 1.1rem;
        }
        .brand-text { font-weight: 800; color: var(--ink); font-size: 1.25rem; }

        .navbar-custom .nav-link {
            color: var(--muted); font-weight: 500; font-size: .95rem;
            padding: 6px 14px; border-radius: 8px; text-decoration: none; margin-left: 4px;
        }
        .navbar-custom .nav-link:hover { color: var(--pink); }
        .navbar-custom .nav-link.active {
            background: var(--pink-light); color: var(--pink); font-weight: 600;
        }

        .user-wrap { display: flex; align-items: center; gap: 8px; margin-left: 12px; cursor: pointer; }
        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--pink); color: #fff;
            display: flex; align-items: center; justify-content: center; font-weight: 700;
        }
        .user-name { color: var(--ink); font-weight: 600; font-size: .9rem; }

        /* ===== CONTAINER ===== */
        .main-container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }

        /* ===== HEADER ===== */
        .label-pink {
            color: var(--pink); font-size: .75rem; font-weight: 700;
            letter-spacing: .5px; text-transform: uppercase; margin-bottom: 5px;
        }
        .page-title { font-size: 1.8rem; font-weight: 700; color: var(--ink); margin-bottom: 5px; }
        .page-subtitle { color: var(--muted); margin-bottom: 25px; }

        /* ===== STAT CARDS ===== */
        .stat-card {
            background: #fff; border: 1px solid var(--line);
            border-radius: 12px; padding: 20px;
        }
        .stat-icon {
            width: 42px; height: 42px; border-radius: 10px;
            background: var(--pink-light); color: var(--pink);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; margin-bottom: 14px;
        }
        .stat-value { font-size: 1.8rem; font-weight: 700; color: var(--ink); }
        .stat-label { color: var(--muted); font-size: .85rem; margin-top: 4px; }

        /* ===== SECTION BOX ===== */
        .section-box {
            background: #fff; border: 1px solid var(--line);
            border-radius: 12px; padding: 24px; height: 100%;
        }
        .section-title { font-size: 1.2rem; font-weight: 700; color: var(--ink); }

        /* ===== BUTTON ===== */
        .btn-pink-outline {
            color: var(--pink); border: 1px solid var(--pink); background: transparent;
            border-radius: 20px; padding: 6px 18px; font-size: .85rem; text-decoration: none;
            display: inline-block;
        }
        .btn-pink-outline:hover { background: var(--pink); color: #fff; text-decoration: none; }

        .btn-pink-solid {
            background: var(--pink); color: #fff; border: none;
            border-radius: 8px; padding: 8px 18px; font-size: .9rem;
            font-weight: 600; cursor: pointer; text-decoration: none;
            display: inline-block;
        }
        .btn-pink-solid:hover { background: var(--pink-dark); color: #fff; }

        /* ===== TABLE RBAC ===== */
        .table-rbac { width: 100%; border-collapse: collapse; }
        .table-rbac th {
            text-align: left; font-size: .75rem; text-transform: uppercase;
            color: var(--muted); font-weight: 600; padding: 10px 8px;
            border-bottom: 1px solid var(--line);
        }
        .table-rbac th.text-center, .table-rbac td.text-center { text-align: center; }
        .table-rbac td {
            padding: 12px 8px; border-bottom: 1px solid var(--line);
            color: #374151; font-size: .9rem;
        }
        .table-rbac tr:last-child td { border-bottom: none; }

        /* ===== ENROLLMENT LIST ===== */
        .enrollment-item { padding: 12px 0; border-bottom: 1px solid var(--line); }
        .enrollment-item:last-child { border-bottom: none; }
        .enrollment-name { font-weight: 600; color: var(--ink); font-size: .95rem; }
        .enrollment-course { color: var(--muted); font-size: .85rem; }
        .enrollment-date { color: var(--muted); font-size: .85rem; }
        .link-pink { color: var(--pink); text-decoration: none; font-size: .9rem; }
        .link-pink:hover { text-decoration: underline; }

        /* ===== DROPDOWN USER MENU ===== */
        .dropdown-custom {
            min-width: 220px;
            padding: 8px 0;
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(214, 51, 108, 0.12);
            margin-top: 10px;
        }
        .dropdown-role-label {
            display: block;
            padding: 6px 18px 4px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: var(--muted);
            text-transform: uppercase;
        }
        .dropdown-custom .dropdown-item {
            padding: 9px 18px;
            font-size: 0.9rem;
            color: var(--ink);
            display: flex;
            align-items: center;
            gap: 10px;
            background: transparent;
            width: 100%;
            border: none;
            text-align: left;
            cursor: pointer;
        }
        .dropdown-custom .dropdown-item i {
            color: var(--pink);
            font-size: 1rem;
        }
        .dropdown-custom .dropdown-item:hover {
            background: var(--pink-light);
            color: var(--pink);
        }
        .dropdown-custom .dropdown-item-danger {
            color: #dc2626;
        }
        .dropdown-custom .dropdown-item-danger i {
            color: #dc2626;
        }
        .dropdown-custom .dropdown-item-danger:hover {
            background: #fee2e2;
            color: #dc2626;
        }
        .dropdown-custom .dropdown-divider {
            margin: 6px 0;
            border-color: var(--line);
        }

        /* ===== FORM SEARCH ===== */
        .form-control, .form-select {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: .9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px var(--pink-light);
            outline: none;
        }
        .form-label { font-weight: 500; }

        /* ===== BADGE STATUS ===== */
        .badge-status {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: .8rem;
            font-weight: 600;
            display: inline-block;
        }
        .badge-open   { background: #dcfce7; color: #166534; }
        .badge-draft  { background: #fef3c7; color: #92400e; }
        .badge-closed { background: #fee2e2; color: #991b1b; }

        /* ===== BUTTON AKSI (Detail / Edit / Hapus) ===== */
        .btn-aksi {
            padding: 4px 12px;
            border-radius: 6px;
            font-size: .8rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid;
            margin: 0 2px;
            cursor: pointer;
            background: transparent;
            display: inline-block;
        }
        .btn-detail { color: #2563eb; border-color: #2563eb; }
        .btn-detail:hover { background: #2563eb; color: #fff; }

        .btn-edit { color: #d97706; border-color: #d97706; }
        .btn-edit:hover { background: #d97706; color: #fff; }

        .btn-hapus { color: #dc2626; border-color: #dc2626; }
        .btn-hapus:hover { background: #dc2626; color: #fff; }

        /* ===== BADGE ROLE ===== */
        .badge-role-admin { background: var(--pink-light); color: var(--pink); }
        .badge-role-operator { background: #dbeafe; color: #1d4ed8; }

        /* ===== RESPONSIVE TABLE ===== */
        .table-responsive { overflow-x: auto; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar-custom">
    <div class="main-container d-flex justify-content-between align-items-center" style="padding: 0 20px;">
        <a href="{{ route('dashboard') }}" class="brand-wrap">
            <span class="brand-logo">K</span>
            <span class="brand-text">KursusKu</span>
        </a>
        <div class="d-flex align-items-center">
            <a href="{{ route('dashboard') }}"   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('course') }}"      class="nav-link {{ request()->routeIs('course') ? 'active' : '' }}">Course</a>
            <a href="{{ route('participant') }}" class="nav-link {{ request()->routeIs('participant') ? 'active' : '' }}">Participant</a>
            <a href="{{ route('enrollment') }}"  class="nav-link {{ request()->routeIs('enrollment') ? 'active' : '' }}">Enrollment</a>
            <a href="{{ route('akun-staff') }}"  class="nav-link {{ request()->routeIs('akun-staff') ? 'active' : '' }}">Akun Staff</a>

            <div class="dropdown">
                <div class="user-wrap dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                    <span class="user-name">{{ auth()->user()->name ?? 'Administrator KursusKu' }}</span>
                </div>
                <ul class="dropdown-menu dropdown-menu-end dropdown-custom">
                    {{-- Label Role --}}
                    <li><span class="dropdown-role-label">ROLE: {{ strtoupper(auth()->user()->role ?? 'ADMIN') }}</span></li>
                    <li><hr class="dropdown-divider"></li>

                    {{-- Dashboard --}}
                    <li>
                        <a class="dropdown-item" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>

                    {{-- Profil Saya --}}
                    <li>
                        <a class="dropdown-item" href="{{ route('profile') }}">
                            <i class="bi bi-person-circle"></i> Profil Saya
                        </a>
                    </li>

                    {{-- Logout --}}
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="GET" action="{{ route('logout') }}">
                            <button class="dropdown-item dropdown-item-danger" type="submit">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

@yield('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>