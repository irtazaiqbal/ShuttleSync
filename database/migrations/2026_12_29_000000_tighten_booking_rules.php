<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Two buses may leave at the same time.
        Schema::table('buses', fn (Blueprint $table) => $table->dropUnique(['departure_time']));

        // One booking per passenger per bus.
        Schema::table('bookings', fn (Blueprint $table) => $table->unique(['user_id', 'bus_id']));
    }

    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $table) => $table->dropUnique(['user_id', 'bus_id']));
        Schema::table('buses', fn (Blueprint $table) => $table->unique('departure_time'));
    }
};
