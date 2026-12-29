@extends('layouts.admin')

@section('title', 'Add New Driver')

@section('content')
<div class="container">
    <div class="form-container">
        <div class="form-box">
            <h2 class="form-title">
                <i class="fas fa-user-tie"></i>
                Add New Driver
            </h2>
            
            <form method="POST" action="{{ route('admin.drivers.store') }}">
                @csrf
                
                <div class="form-group">
                    <label for="name">
                        <i class="fas fa-user"></i>
                        Driver Name
                    </label>
                    <input type="text" id="name" name="name" placeholder="Enter driver name" required>
                </div>
                
                <div class="form-group">
                    <label for="license_number">
                        <i class="fas fa-id-card"></i>
                        License Number
                    </label>
                    <input type="text" id="license_number" name="license_number" placeholder="Enter license number" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">
                        <i class="fas fa-phone"></i>
                        Phone Number
                    </label>
                    <input type="text" id="phone" name="phone" placeholder="Enter phone number" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Add Driver
                    </button>
                    <a href="{{ url('admin/dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
