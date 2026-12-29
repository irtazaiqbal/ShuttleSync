<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'User Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="user-layout">
      
        <header class="user-header">
            <div class="logo">
                <i class="fas fa-bus"></i>
                <div class="logo-text">
                    <h2>ShuttleSync</h2>
                    <p>Passenger Portal</p>
                </div>
            </div>
            
            <div class="user-info-section">
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="user-details">
                        <strong>{{ $user->name ?? 'User' }}</strong>
                        <span>{{ $user->email ?? 'user@example.com' }}</span>
                    </div>
                </div>
                
                <nav class="user-nav">
                    <a href="{{ url('/user/dashboard') }}" class="{{ request()->is('user/dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                    <a href="{{ url('/my-bookings') }}" class="{{ request()->is('my-bookings') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-list"></i>
                        My Bookings
                    </a>
                    <form method="POST" action="{{ url('/logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn" style="border: 0; cursor: pointer; font: inherit;">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </button>
                    </form>
                </nav>
            </div>
        </header>


        <main class="user-main">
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

            <div class="container">
                @yield('content')
            </div>
        </main>

        
        <footer class="user-footer">
            <p>ShuttleSync Bus Service &copy; {{ date('Y') }}</p>
        </footer>
    </div>
</body>
</html>