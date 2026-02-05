<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('gps_tracks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fake_driver_id')->constrained('fake_drivers')->cascadeOnDelete();

            $table->timestamp('fix_at')->nullable();
            $table->decimal('lat', 10, 7);
            $table->decimal('lon', 10, 7);
            $table->decimal('speed', 8, 2)->nullable();
            $table->decimal('direction', 8, 2)->nullable();
            $table->decimal('battery', 6, 2)->nullable();
            $table->decimal('elevation', 10, 2)->nullable();

            $table->json('raw')->nullable();
            $table->timestamps();

            $table->index(['fake_driver_id', 'created_at']);
            $table->index(['fix_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gps_tracks');
    }
};
