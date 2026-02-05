<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mobile_message_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mobile_message_id')->constrained('mobile_messages')->cascadeOnDelete();
            $table->foreignId('fake_driver_id')->constrained('fake_drivers')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['mobile_message_id', 'fake_driver_id'], 'mmr_unique');
            $table->index(['fake_driver_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobile_message_recipients');
    }
};
