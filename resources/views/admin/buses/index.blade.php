@extends('layouts.admin')

@section('title', 'All Buses')

@section('content')
<div class="container">
    <div class="page-header">
        <h1>All Buses</h1>
        <a href="{{ route('admin.buses.create') }}" class="btn btn-primary">➕ Add New Bus</a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Bus Number</th>
                    <th>Route</th>
                    <th>Driver</th>
                    <th>Available Seats</th>
                    <th>Total Seats</th>
                </tr>
            </thead>
            <tbody>
                @forelse($buses as $bus)
                <tr>
                    <td>{{ $bus->bus_number }}</td>
                    <td>{{ $bus->route }}</td>
                    <td>{{ $bus->driver->name ?? 'Not assigned' }} </td>

                    <td>{{ $bus->available_seats }}</td>
                    <td>{{ $bus->total_seats }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        <i class="fas fa-bus"></i>
                        No buses found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }
    
    .empty-state i {
        font-size: 30px;
        margin-bottom: 10px;
        display: block;
    }
</style>
@endsection