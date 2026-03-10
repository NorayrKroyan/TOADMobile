<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Create mobile_message_acknowledgements table.
     *
     * Purpose:
     * - Records when a driver acknowledges a message.
     * - Captures optional telemetry at the moment of acknowledgement.
     *
     * Unique constraint:
     * - One acknowledgement row per (message, driver) pair.
     * - Controller uses updateOrCreate, so repeated acknowledges update the same row.
     */
    public function up(): void
    {
        Schema::create('mobile_message_acknowledgements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mobile_message_id')->constrained('mobile_messages')->cascadeOnDelete();
            $table->foreignId('fake_driver_id')->constrained('fake_drivers')->cascadeOnDelete();

            // When the driver acknowledged the message.
            $table->timestamp('ack_at')->nullable();

            // Optional positional/telemetry metadata at acknowledgement time.
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lon', 10, 7)->nullable();
            $table->decimal('speed', 8, 2)->nullable();
            $table->decimal('direction', 8, 2)->nullable();
            $table->decimal('battery', 6, 2)->nullable();
            $table->decimal('elevation', 10, 2)->nullable();

            // Flexible metadata payload.
            $table->json('meta')->nullable();

            $table->timestamps();

            $table->unique(['mobile_message_id', 'fake_driver_id'], 'ack_unique');
            $table->index(['fake_driver_id', 'created_at']);
        });
    }

    /**
     * Drop acknowledgements table.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobile_message_acknowledgements');
    }
};
