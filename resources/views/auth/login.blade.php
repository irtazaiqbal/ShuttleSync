@extends('layouts.guest')

@section('title', 'Login - ShuttleSync')

@section('auth-header')
<h2><i class="fas fa-sign-in-alt"></i> Login to Your Account</h2>
<p>Access the ShuttleSync management dashboard</p>
@endsection

@section('content')
<form method="POST" action="/login" class="auth-form">
    @csrf
    
    <div class="form-group">
        <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
    </div>
    
    <div class="form-group">
        <label for="password"><i class="fas fa-lock"></i> Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
    </div>
    
    <button type="submit" class="btn btn-primary btn-block">
        <i class="fas fa-sign-in-alt"></i> Login
    </button>
    
    <div class="auth-links">
        <p>Don't have an account? <a href="/register">Register here</a></p>
    </div>
</form>
@endsection