@extends('layouts.admin')

@section('title', 'All Drivers')

@section('content')
<div class="container">
    <div class="page-header">
        <h1>All Drivers</h1>
        <a href="{{ route('admin.drivers.create') }}" class="btn btn-primary">➕ Add New Driver</a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Driver Name</th>
                    <th>License Number</th>
                    <th>Phone</th>
                    <th>Total Buses</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($drivers as $driver)
                <tr>
                    <td>{{ $driver->name }}</td>
                    <td>{{ $driver->license_number }}</td>
                    <td>{{ $driver->phone }}</td>
                    <td>{{ $driver->buses_count }}</td>
                    <td>
                        <a href="{{ route('admin.drivers.edit', $driver) }}" class="btn btn-edit btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.drivers.destroy', $driver) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete btn-sm" onclick="return confirm('Delete this driver?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        <i class="fas fa-user-tie"></i>
                        No drivers found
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
