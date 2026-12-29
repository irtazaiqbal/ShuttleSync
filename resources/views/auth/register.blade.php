@extends('layouts.guest')

@section('title', 'Register - ShuttleSync')

@section('auth-header')
<h2><i class="fas fa-user-plus"></i> Create New Account</h2>
<p>Register for the ShuttleSync management system</p>
@endsection

@section('content')
<form method="POST" action="/register" class="auth-form">
    @csrf
    
    <div class="form-group">
        <label for="name"><i class="fas fa-user"></i> Full Name</label>
        <input type="text" id="name" name="name" placeholder="Enter your full name" required>
    </div>
    
    <div class="form-group">
        <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
    </div>
    
    <div class="form-group">
        <label for="password"><i class="fas fa-lock"></i> Password</label>
        <input type="password" id="password" name="password" placeholder="Create a password" required>
    </div>
    
    <div class="form-group">
        <label for="password_confirmation"><i class="fas fa-lock"></i> Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>
    </div>
    
    <button type="submit" class="btn btn-primary btn-block">
        <i class="fas fa-user-plus"></i> Register Account
    </button>
    
    <div class="auth-links">
        <p>Already have an account? <a href="/login">Login here</a></p>
    </div>
</form>
@endsection