<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DriverController extends Controller
{
    public function index()
    {
        return view('admin.drivers.index', ['drivers' => Driver::withCount('buses')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.drivers.create');
    }

    public function store(Request $request)
    {
        Driver::create($this->validated($request));

        return redirect()->route('admin.drivers.index')->with('success', 'Driver added.');
    }

    public function edit(Driver $driver)
    {
        return view('admin.drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $driver->update($this->validated($request, $driver));

        return redirect()->route('admin.drivers.index')->with('success', 'Driver updated.');
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();

        return redirect()->route('admin.drivers.index')->with('success', 'Driver deleted.');
    }

    private function validated(Request $request, ?Driver $driver = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'license_number' => ['required', 'string', 'max:50', Rule::unique('drivers')->ignore($driver)],
            'phone' => 'required|string|max:30',
        ]);
    }
}
