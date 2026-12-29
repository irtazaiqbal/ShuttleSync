@extends('layouts.user')

@section('title', 'My Bookings')

@section('content')
<div class="page-header">
    <h2><i class="fas fa-clipboard-list"></i> My Bookings</h2>
    
</div>

<div class="bookings-container">
    @if($bookings->isEmpty())
    <div class="empty-state">
        <i class="fas fa-clipboard-check"></i>
        <h3>No Bookings Found</h3>
        <p>You haven't made any booking requests yet</p>
        <a href="{{ url('/user/dashboard') }}" class="btn btn-primary" style="margin-top: 20px;">
            <i class="fas fa-bus"></i> Browse Available Buses
        </a>
    </div>
    @else
    <div class="bookings-list">
        @foreach($bookings as $booking)
        <div class="booking-item">
            <div class="booking-info">
                <p>
                    <i class="fas fa-user"></i>
                    <b>User:</b> {{ $booking->user->name }}
                </p>
                
                <p>
                    <i class="fas fa-route"></i>
                    <b>Route:</b> {{ optional($booking->bus)->route ?? 'Bus Deleted!!' }}
                </p>
                
                <p>
                    <i class="fas fa-hashtag"></i>
                    <b>Bus Number:</b> {{ $booking->bus->bus_number ?? 'Bus Deleted!!' }}
                </p>
                
                <p>
                    <i class="fas fa-clock"></i>
                    <b>Request Date:</b> {{ $booking->created_at->format('M d, Y h:i A') }}
                </p>
                
                <p>
                    <i class="fas fa-info-circle"></i>
                    <b>Status:</b>
                    @if($booking->status == 0)
                    <span style="color: #856404; background: #fff3cd; padding: 3px 10px; border-radius: 20px; font-size: 14px;">
                        ⏳ Pending
                    </span>
                    @elseif($booking->status == 2)
                    <span style="color: #721c24; background: #f8d7da; padding: 3px 10px; border-radius: 20px; font-size: 14px;">
                        Rejected
                    </span>
                    @else
                    <span style="color: #155724; background: #d4edda; padding: 3px 10px; border-radius: 20px; font-size: 14px;">
                        ✅ Approved
                    </span>
                    @endif
                </p>
                <form method="POST" action="/my-bookings/{{ $booking->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary btn-sm">{{ $booking->status == 2 ? 'Remove' : 'Cancel booking' }}</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection