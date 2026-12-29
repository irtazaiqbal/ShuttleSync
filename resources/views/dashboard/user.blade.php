@extends('layouts.user')

@section('title', 'User Dashboard')

@section('content')
<div class="page-header">
    <h2><i class="fas fa-tachometer-alt"></i> User Dashboard</h2>
    <p>Welcome, {{$user->name }}! Browse available buses and request bookings</p>
</div>

@if($buses->isEmpty())
<div class="empty-state">
    <i class="fas fa-bus"></i>
    <h3>No Buses Available</h3>
    <p>Check back later for available bus schedules</p>
</div>
@else
<div class="buses-list">
    @foreach($buses as $bus)
    <div class="bus-card">
        <div class="bus-info">
            <div class="info-item">
                <i class="fas fa-route"></i>
                <b>Route:</b> {{ $bus->route }}
            </div>
            
            <div class="info-item">
                <i class="fas fa-chair"></i>
                <b>Available Seats:</b> {{ $bus->available_seats }}
            </div>
            
            @if($bus->driver)
            <div class="info-item">
                <i class="fas fa-user-tie"></i>
                <b>Driver:</b> {{ $bus->driver->name }}
            </div>
            @endif
            
            @if($bus->departure_time)
            <div class="info-item">
                <i class="fas fa-clock"></i>
                <b>Departure:</b> {{ date('h:i A', strtotime($bus->departure_time)) }}
            </div>
            @endif
        </div>
        
        @php($booking = $bookings->get($bus->id))
        @if($booking && $booking->status !== \App\Models\Booking::REJECTED)
        <div class="booking-status {{ $booking->status === \App\Models\Booking::PENDING ? 'status-pending' : 'status-approved' }}">
            <span>{{ $booking->status === \App\Models\Booking::PENDING ? 'Pending approval' : 'Seat approved' }}</span>
        </div>
        @elseif($bus->available_seats < 1)
        <div class="booking-status">Bus full</div>
        @else
        <form method="POST" action="/book-bus/{{ $bus->id }}">
            @csrf
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-ticket-alt"></i>
                Request Booking
            </button>
        </form>
        @endif
    </div>
    @endforeach
</div>
@endif
@endsection