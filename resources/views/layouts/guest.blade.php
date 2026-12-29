<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Shuttle Bus Management')</title>
    <link rel="stylesheet" href="{{ asset('css/auth/background.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth/auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>
    <div class="background-container">
     
        
        
     
        <div class="route-line route-line-1"></div>
        <div class="route-line route-line-2"></div>
        <div class="route-line route-line-3"></div>
        
    
        <div class="route-stop stop-1"><i class="fas fa-map-marker-alt"></i></div>
        <div class="route-stop stop-2"><i class="fas fa-map-marker-alt"></i></div>
        <div class="route-stop stop-3"><i class="fas fa-map-marker-alt"></i></div>
        <div class="route-stop stop-4"><i class="fas fa-map-marker-alt"></i></div>
        <div class="route-stop stop-5"><i class="fas fa-map-marker-alt"></i></div>
    </div>
    
    <div class="main-container">
        <header class="system-header">
            <div class="logo-container">
                <i class="fas fa-bus logo-icon"></i>
                <div class="logo-text">
                    <h1>ShuttleSync</h1>
                    <p>Bus Management System</p>
                </div>
            </div>
            
            <nav class="auth-nav">
                <a href="/login" class="{{ request()->is('login') ? 'active' : '' }}"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="/register" class="{{ request()->is('register') ? 'active' : '' }}"><i class="fas fa-user-plus"></i> Register</a>
            </nav>
        </header>
        
        <main class="auth-main">
            <div class="auth-card">
                <div class="auth-header">
                    @yield('auth-header')
                </div>
                
                <div class="auth-content">
                    @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                    @endif
                    
                    @if($errors->any())
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <p>{{ $errors->first() }}</p>
                    </div>
                    @endif
                    
                    @yield('content')
                </div>
                
                <div class="auth-footer">
                    <p>ShuttleSync &copy; {{ date('Y') }}. All rights reserved.</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>