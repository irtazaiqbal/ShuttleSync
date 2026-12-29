@extends('layouts.guest')

@section('title', 'Verify OTP - ShuttleSync')

@section('auth-header')
<h2><i class="fas fa-shield-alt"></i> Verify Your Account</h2>
<p>Enter the OTP sent to your email</p>
@endsection

@section('content')
<form method="POST" action="/verify-otp" class="auth-form">
    @csrf
    
    <div class="otp-info">
        <div class="otp-icon">
            <i class="fas fa-mobile-alt"></i>
        </div>
        <p>For security purposes, we've sent a One-Time Password (OTP) to your registered email address.</p>
    </div>
    
    <div class="form-group">
        <label for="otp"><i class="fas fa-key"></i> Enter OTP</label>
        <input type="text" id="otp" name="otp" placeholder="Enter 6-digit OTP" required maxlength="6">
        <small class="otp-hint">Enter the 6-digit code you received</small>
    </div>
    
    <button type="submit" class="btn btn-primary btn-block">
        <i class="fas fa-check-circle"></i> Verify OTP
    </button>
    
   
</form>

<style>
    .otp-info {
        background-color: #f0f9ff;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        text-align: center;
        border-left: 4px solid #0ea5e9;
    }
    
    .otp-icon {
        font-size: 2rem;
        color: #0ea5e9;
        margin-bottom: 1rem;
    }
    
    .otp-info p {
        color: #0369a1;
        line-height: 1.5;
    }
    
    .otp-hint {
        color: #6b7280;
        font-size: 0.85rem;
        margin-top: 0.3rem;
        display: block;
    }
    
</style>
@endsection