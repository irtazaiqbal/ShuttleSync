<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BusController extends Controller
{
    public function index()
    {
        return view('admin.buses.index', ['buses' => Bus::with('driver')->orderBy('bus_number')->get()]);
    }

    public function create()
    {
        return view('admin.buses.create', ['drivers' => Driver::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        Bus::create($data + ['available_seats' => $data['total_seats']]);

        return redirect()->route('admin.buses.index')->with('success', 'Bus added.');
    }

    public function edit(Bus $bus)
    {
        return view('admin.buses.edit', ['bus' => $bus, 'drivers' => Driver::orderBy('name')->get()]);
    }

    public function update(Request $request, Bus $bus)
    {
        $data = $this->validated($request, $bus);

        DB::transaction(function () use ($bus, $data) {
            $bus = Bus::lockForUpdate()->findOrFail($bus->id);
            $booked = $bus->total_seats - $bus->available_seats;

            if ($data['total_seats'] < $booked) {
                throw ValidationException::withMessages([
                    'total_seats' => "This bus already has {$booked} approved bookings.",
                ]);
            }

            $bus->update($data + ['available_seats' => $data['total_seats'] - $booked]);
        });

        return redirect()->route('admin.buses.index')->with('success', 'Bus updated.');
    }

    public function destroy(Bus $bus)
    {
        $bus->delete();

        return redirect()->route('admin.buses.index')->with('success', 'Bus deleted.');
    }

    private function validated(Request $request, ?Bus $bus = null): array
    {
        return $request->validate([
            'bus_number' => ['required', 'string', 'max:50', Rule::unique('buses')->ignore($bus)],
            'route' => 'required|string|max:150',
            'driver_id' => 'required|exists:drivers,id',
            'total_seats' => 'required|integer|min:1|max:100',
            'departure_time' => 'required|date_format:H:i,H:i:s',
        ]);
    }
}
