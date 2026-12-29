@extends('layouts.admin')

@section('title', 'Pending Bookings')

@section('content')
<div class="container">
    <div class="page-header">
        <h1>Pending Bookings</h1>
    </div>

    <div class="bookings-container">
        @forelse($bookings as $booking)
        <div class="booking-card">
            <div class="booking-info">
                <div class="info-group">
                    <div class="info-label">
                        <i class="fas fa-user"></i>
                        User
                    </div>
                    <div class="info-value">{{ $booking->user->name ?? 'Unknown User' }}</div>
                </div>
                
                <div class="info-group">
                    <div class="info-label">
                        <i class="fas fa-route"></i>
                        Bus Route
                    </div>
                    <div class="info-value">{{ $booking->bus->route ?? 'Bus Deleted' }}</div>
                </div>
                
                <div class="info-group">
                    <div class="info-label">
                        <i class="fas fa-chair"></i>
                        Seats Available
                    </div>
                    <div class="info-value">{{ $booking->bus->available_seats ?? 'N/A' }}</div>
                </div>
            </div>
            
            @if($booking->bus)
            <form method="POST" action="/admin/bookings/{{ $booking->id }}/approve" style="margin-top: 20px;">
                @csrf
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check-circle"></i>
                    Approve
                </button>
            </form>
            <form method="POST" action="/admin/bookings/{{ $booking->id }}/reject" style="margin-top: 10px;">
                @csrf
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-times-circle"></i>
                    Reject
                </button>
            </form>
            @endif
        </div>
        @empty
        <div class="empty-state">
            <i class="fas fa-clipboard-check" style="font-size: 50px; margin-bottom: 20px; color: #ddd;"></i>
            <p>No pending bookings.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection