<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Hotel') }} - Admin</title>

        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet"
        >
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
            rel="stylesheet"
        >
        <style>
            :root {
                --admin-bg: #f4f6fb;
                --sidebar-bg: #0b1220;
                --sidebar-border: #131c2f;
                --sidebar-text: #cbd5f5;
                --sidebar-active: #1e293b;
                --card-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            }
            body {
                background: var(--admin-bg);
            }
            .sidebar {
                width: 270px;
                min-height: 100vh;
                background: var(--sidebar-bg);
                border-right: 1px solid var(--sidebar-border);
                position: sticky;
                top: 0;
            }
            .sidebar-brand {
                font-weight: 700;
                letter-spacing: 0.03em;
                color: #ffffff;
            }
            .sidebar .nav-link {
                color: var(--sidebar-text);
                padding: 0.7rem 1rem;
                border-radius: 0.75rem;
                font-weight: 500;
                display: flex;
                align-items: center;
                gap: 0.65rem;
                transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
            }
            .sidebar .nav-link:hover,
            .sidebar .nav-link.active {
                background: var(--sidebar-active);
                color: #ffffff;
                transform: translateX(2px);
            }
            .sidebar-section {
                font-size: 0.75rem;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                color: #94a3b8;
            }
            .content-wrapper {
                min-height: 100vh;
            }
            .topbar {
                background: #ffffff;
                border-bottom: 1px solid #e2e8f0;
                box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
            }
            .card-hover {
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }
            .card-hover:hover {
                transform: translateY(-4px);
                box-shadow: var(--card-shadow);
            }
        </style>
    </head>
    <body>
        <div class="d-flex">
            <aside class="sidebar p-3">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-building text-warning fs-4"></i>
                    <span class="sidebar-brand">Hotel Admin</span>
                </div>

                <div class="sidebar-section mb-2">Main</div>
                <nav class="nav flex-column gap-1 mb-4">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard', 'dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}" href="{{ route('rooms.index') }}">
                        <i class="bi bi-door-open"></i>
                        Rooms
                    </a>
                    <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                        <i class="bi bi-people"></i>
                        Customers
                    </a>
                    <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}">
                        <i class="bi bi-calendar-check"></i>
                        Bookings
                    </a>
                    <a class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">
                        <i class="bi bi-credit-card"></i>
                        Payments
                    </a>
                </nav>

                <div class="sidebar-section mb-2">Insights</div>
                <nav class="nav flex-column gap-1">
                    <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
                        <i class="bi bi-graph-up"></i>
                        Reports
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm w-100">Logout</button>
                    </form>
                </nav>
            </aside>

            <div class="flex-grow-1 content-wrapper">
                <nav class="navbar navbar-expand-lg topbar">
                    <div class="container-fluid">
                        <div>
                            <h1 class="h5 mb-0">Admin Dashboard</h1>
                            <div class="text-muted small">Welcome back, {{ auth()->user()->name ?? 'Admin' }}</div>
                        </div>
                        <div class="ms-auto d-flex align-items-center gap-3">
                            <span class="badge bg-light text-muted border">{{ now()->format('M d, Y') }}</span>
                        </div>
                    </div>
                </nav>

                <main class="container-fluid py-4">
                    @yield('content')
                </main>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </body>
</html>
