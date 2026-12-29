@extends('layouts.admin')

@section('title', 'Edit Bus')

@section('content')
<div class="container">
    <div class="form-container">
        <div class="form-box">
            <h2 class="form-title">
                <i class="fas fa-bus"></i> Edit Bus
            </h2>
            
            <form method="POST" action="{{ route('admin.buses.update', $bus->id) }}">
                @csrf
                @method('PUT') 

                <div class="form-group">
                    <label for="bus_number"><i class="fas fa-hashtag"></i> Bus Number</label>
                    <input type="text" id="bus_number" name="bus_number" value="{{ $bus->bus_number }}" required>
                </div>
                
                <div class="form-group">
                    <label for="route"><i class="fas fa-route"></i> Route</label>
                    <input type="text" id="route" name="route" value="{{ $bus->route }}" required>
                </div>
                
               {{-- DRIVER DROPDOWN --}}
                <div class="form-group">
                    <label for="driver_id">
                        <i class="fas fa-user-tie"></i>
                        Driver
                    </label>
                    <select id="driver_id" name="driver_id" required>
                        <option value="">Select Driver</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}" @selected($driver->id === $bus->driver_id)>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="total_seats"><i class="fas fa-chair"></i> Total Seats</label>
                    <input type="number" id="total_seats" name="total_seats" value="{{ $bus->total_seats }}" required min="1">
                </div>
                
                <div class="form-group">
                    <label for="departure_time"><i class="fas fa-clock"></i> Departure Time</label>
                    <input type="time" id="departure_time" name="departure_time" value="{{ substr($bus->departure_time, 0, 5) }}" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Bus
                    </button>
                    <a href="{{ route('admin.buses.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
