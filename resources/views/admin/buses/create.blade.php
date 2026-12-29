@extends('layouts.admin')

@section('title', 'Add New Bus')

@section('content')
<div class="container">
    <div class="form-container">
        <div class="form-box">
            <h2 class="form-title">
                <i class="fas fa-bus"></i>
                Add New Bus
            </h2>
            
            <form method="POST" action="{{ route('admin.buses.store') }}">
                @csrf
                
                <div class="form-group">
                    <label for="bus_number">
                        <i class="fas fa-hashtag"></i>
                        Bus Number
                    </label>
                    <input type="text" id="bus_number" name="bus_number" placeholder="Enter bus number" required>
                </div>
                
                <div class="form-group">
                    <label for="route">
                        <i class="fas fa-route"></i>
                        Route
                    </label>
                    <input type="text" id="route" name="route" placeholder="Enter bus route" required>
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
                            <option value="{{ $driver->id }}">
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>




                
                <div class="form-group">
                    <label for="total_seats">
                        <i class="fas fa-chair"></i>
                        Total Seats
                    </label>
                    <input type="number" id="total_seats" name="total_seats" placeholder="Enter total seats" required min="1">
                </div>
                
                <div class="form-group">
                    <label for="departure_time">
                        <i class="fas fa-clock"></i>
                        Departure Time
                    </label>
                    <input type="time" id="departure_time" name="departure_time" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Add Bus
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