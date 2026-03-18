<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Hotel') }}</title>

        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet"
        >
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
            rel="stylesheet"
        >

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --sidebar-bg: #0b1220;
                --sidebar-text: #cbd5f5;
                --sidebar-active: #1e293b;
            }
            body {
                background: #f4f6fb;
            }
            .sidebar {
                width: 260px;
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                background: var(--sidebar-bg);
                padding: 1rem;
                overflow-y: auto;
            }
            .sidebar .nav-link {
                color: var(--sidebar-text);
                padding: 0.65rem 0.9rem;
                border-radius: 0.5rem;
                display: flex;
                align-items: center;
                gap: 0.6rem;
                font-weight: 500;
            }
            .sidebar .nav-link:hover,
            .sidebar .nav-link.active {
                background: var(--sidebar-active);
                color: #ffffff;
            }
            .content-wrapper {
                margin-left: 260px;
                min-height: 100vh;
            }
            @media (max-width: 991.98px) {
                .sidebar {
                    position: static;
                    width: 100%;
                    border-radius: 0;
                }
                .content-wrapper {
                    margin-left: 0;
                }
            }
        </style>
    </head>
    <body>
        <div class="sidebar">
            <div class="text-white fw-semibold fs-5 mb-4">Hotel Admin</div>
            <nav class="nav flex-column gap-1">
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
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="#">
                    <i class="bi bi-graph-up"></i>
                    Reports
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">Logout</button>
                </form>
            </nav>
        </div>

        <div class="content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
                <div class="container-fluid">
                    <span class="navbar-brand">{{ config('app.name', 'Hotel') }}</span>
                    <div class="ms-auto text-muted small">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </div>
                </div>
            </nav>

            <main class="container-fluid py-4">
                @yield('content')
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
