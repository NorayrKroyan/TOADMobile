<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Create mobile_messages table.
     *
     * Purpose:
     * - Stores driver-facing messages.
     * - Supports both broadcast and targeted delivery.
     * - Supports scheduling and expiration windows.
     *
     * Important flags:
     * - broadcast = true  => visible to all drivers
     * - broadcast = false => visible only if linked in recipients table
     * - is_active = true  => message can be shown
     */
    public function up(): void
    {
        Schema::create('mobile_messages', function (Blueprint $table) {
            $table->id();

            // Short message subject/title shown in list UI.
            $table->string('title', 200);

            // Full message body text.
            $table->text('body');

            // True = all drivers, false = targeted to recipients only.
            $table->boolean('broadcast')->default(false);

            // Severity level can drive UI color/priority.
            // Expected examples: info, warning, critical
            $table->string('severity', 20)->default('info');

            // Optional visibility start/end window.
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            // Allows soft disabling without deleting message data.
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Indexes for common message filtering logic.
            $table->index(['broadcast', 'is_active']);
            $table->index(['starts_at', 'expires_at']);
        });
    }

    /**
     * Drop mobile_messages table.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobile_messages');
    }
};
