<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Create mobile_message_recipients pivot table.
     *
     * Purpose:
     * - Connects targeted messages to specific fake drivers.
     * - Only needed for non-broadcast messages.
     *
     * Unique constraint:
     * - Prevents the same driver being linked to the same message twice.
     */
    public function up(): void
    {
        Schema::create('mobile_message_recipients', function (Blueprint $table) {
            $table->id();

            // Parent message. Cascade delete keeps pivot clean if message is removed.
            $table->foreignId('mobile_message_id')->constrained('mobile_messages')->cascadeOnDelete();

            // Assigned driver. Cascade delete keeps pivot clean if driver is removed.
            $table->foreignId('fake_driver_id')->constrained('fake_drivers')->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['mobile_message_id', 'fake_driver_id'], 'mmr_unique');
            $table->index(['fake_driver_id']);
        });
    }

    /**
     * Drop recipients pivot table.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobile_message_recipients');
    }
};
