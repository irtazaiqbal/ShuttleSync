<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-layout">
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <i class="fas fa-bus"></i>
                <div class="logo-text">
                    <h2>ShuttleSync</h2>
                    <p>Admin Panel</p>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <a href="{{ url('admin/dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                <a href="{{ route('admin.buses.create') }}" class="{{ request()->routeIs('admin.buses.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle"></i>
                    Add Bus
                </a>
                <a href="{{ route('admin.drivers.create') }}" class="{{ request()->routeIs('admin.drivers.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle"></i>
                    Add Driver
                </a>
                <a href="{{ route('admin.buses.index') }}" class="{{ request()->routeIs('admin.buses.index') ? 'active' : '' }}">
                    <i class="fas fa-bus"></i>
                    All Buses
                </a>
                <a href="{{ url('/admin/bookings') }}" class="{{ request()->is('admin/bookings') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list"></i>
                    Pending Bookings
                </a>
                 <a href="{{ url('/admin/approvedbookings') }}" class="{{ request()->is('admin/approvedbookings') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list"></i>
                    Approved Bookings
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <form method="POST" action="{{ url('/logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn" style="border: 0; cursor: pointer; font: inherit;">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </button>
                    </form>
            </div>
        </div>


        <main class="admin-main">
            @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <p>{{ session('success') }}</p>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <p>{{ session('error') }}</p>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <p>{{ $errors->first() }}</p>
            </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>