@extends('layouts.admin')

@section('title', 'Edit Driver')

@section('content')
<div class="container">
    <div class="form-container">
        <div class="form-box">
            <h2 class="form-title">
                <i class="fas fa-user-tie"></i>
                Edit Driver
            </h2>
            
            <form method="POST" action="{{ route('admin.drivers.update', $driver) }}">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="name">
                        <i class="fas fa-user"></i>
                        Driver Name
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $driver->name) }}" placeholder="Enter driver name" required>
                </div>
                
                <div class="form-group">
                    <label for="license_number">
                        <i class="fas fa-id-card"></i>
                        License Number
                    </label>
                    <input type="text" id="license_number" name="license_number" value="{{ old('license_number', $driver->license_number) }}" placeholder="Enter license number" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">
                        <i class="fas fa-phone"></i>
                        Phone Number
                    </label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $driver->phone) }}" placeholder="Enter phone number" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Save Changes
                    </button>
                    <a href="{{ route('admin.drivers.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
