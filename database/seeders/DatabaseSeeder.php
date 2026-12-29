<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\Driver;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        $routes = [
            ['SB-101', 'Main Gate to Library', '08:00'],
            ['SB-102', 'Hostels to Academic Block', '08:30'],
            ['SB-103', 'City Centre to Campus', '09:00'],
        ];

        foreach ($routes as $i => [$number, $route, $time]) {
            $driver = Driver::firstOrCreate(
                ['license_number' => 'DEMO-'.($i + 1)],
                ['name' => 'Demo Driver '.($i + 1), 'phone' => '0300-000000'.($i + 1)],
            );

            Bus::firstOrCreate(['bus_number' => $number], [
                'route' => $route, 'driver_id' => $driver->id,
                'total_seats' => 30, 'available_seats' => 30, 'departure_time' => $time,
            ]);
        }
    }
}
