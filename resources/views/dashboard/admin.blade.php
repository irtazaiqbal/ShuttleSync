@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <div class="page-header">
        <h1>Admin Dashboard</h1>
        
        <div class="admin-info">
            <div class="info-item">
                <strong>Welcome,</strong>
                <span>{{ $admin->name }}</span>
            </div>
            <div class="info-item">
                <strong>Email:</strong>
                <span>{{ $admin->email }}</span>
            </div>
            <div class="info-item">
                <strong>Role:</strong>
                <span>{{ $admin->role }}</span>
            </div>
        </div>
        
        <div class="dashboard-actions">
            <a href="{{ route('admin.buses.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                 Add New Bus
            </a>
            <a href="{{ route('admin.drivers.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                 Add Driver
            </a>
            <a href="{{ url('/admin/bookings') }}" class="btn btn-secondary">
                <i class="fas fa-clipboard-list"></i>
                View Pending Bookings
            </a>
             <a href="{{ url('/admin/approvedbookings') }}" class="btn btn-secondary">
                <i class="fas fa-clipboard-list"></i>
                View All Bookings
            </a>
             <a href="{{ route('admin.drivers.index') }}" class="btn btn-secondary">
                <i class="fas fa-clipboard-list"></i>
                View All drivers
            </a>
        </div>
    </div>

    <div class="card">
        <h2 style="margin-bottom: 20px; color: #333;">All Buses</h2>
        
        @if($buses->isEmpty())
        <div class="empty-state">
            <i class="fas fa-bus" style="font-size: 50px; margin-bottom: 20px; color: #ddd;"></i>
            <p>No buses found. Add your first bus to get started.</p>
        </div>
        @else
        <div class="buses-grid">
            @foreach($buses as $bus)
            <div class="bus-card">
                <div class="bus-route">
                    <i class="fas fa-route"></i>
                    {{ $bus->route }}
                </div>
                
                <div class="bus-details">
                    <div style="margin-bottom: 10px;">
                        <strong>Driver:</strong> {{ $bus->driver->name  ?? 'Not Assigned' }}
                    </div>
                    <div style="margin-bottom: 10px;">
                        <strong>Seats:</strong> {{ $bus->available_seats ?? 0 }} available
                    </div>
                    <div>
                        <strong>Departure:</strong> 
                        @if($bus->departure_time)
                            {{ date('h:i A', strtotime($bus->departure_time)) }}
                        @else
                            Not set
                        @endif
                    </div>
                </div>
                
                <div class="bus-actions">
                    <a href="{{ route('admin.buses.edit', $bus->id) }}" class="btn btn-edit btn-sm">
                        <i class="fas fa-edit"></i>
                        Edit
                    </a>
                    
                    <form method="POST" action="{{ route('admin.buses.destroy', $bus->id) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete btn-sm" onclick="return confirm('Are you sure you want to delete this bus?')">
                            <i class="fas fa-trash"></i>
                            Delete
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<style>
    .bus-details {
        margin: 15px 0;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }
</style>
@endsection