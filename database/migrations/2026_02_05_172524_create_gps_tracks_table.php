<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Create gps_tracks table.
     *
     * Purpose:
     * - Stores GPS telemetry submitted by authenticated fake drivers.
     * - Keeps normalized columns for filtering/reporting.
     * - Keeps raw JSON payload for troubleshooting and future extension.
     */
    public function up(): void
    {
        Schema::create('gps_tracks', function (Blueprint $table) {
            $table->id();

            // Driver that submitted the GPS point.
            $table->foreignId('fake_driver_id')->constrained('fake_drivers')->cascadeOnDelete();

            // Device-reported fix time, if supplied.
            $table->timestamp('fix_at')->nullable();

            // Core location.
            $table->decimal('lat', 10, 7);
            $table->decimal('lon', 10, 7);

            // Optional telemetry details.
            $table->decimal('speed', 8, 2)->nullable();
            $table->decimal('direction', 8, 2)->nullable();
            $table->decimal('battery', 6, 2)->nullable();
            $table->decimal('elevation', 10, 2)->nullable();

            // Original JSON payload.
            $table->json('raw')->nullable();

            $table->timestamps();

            // Helpful indexes for common reporting queries.
            $table->index(['fake_driver_id', 'created_at']);
            $table->index(['fix_at']);
        });
    }

    /**
     * Drop gps_tracks table.
     */
    public function down(): void
    {
        Schema::dropIfExists('gps_tracks');
    }
};
