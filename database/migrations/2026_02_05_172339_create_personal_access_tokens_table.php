<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create Laravel Sanctum token table.
     *
     * This table is critical for the mobile API because FakeDriver uses
     * HasApiTokens and login() generates tokens stored here.
     *
     * tokenable_type + tokenable_id allow polymorphic ownership, so tokens
     * can belong to different authenticatable model classes.
     */
    public function up(): void
    {
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();

            // Polymorphic owner fields:
            // tokenable_type => model class
            // tokenable_id   => model primary key
            $table->morphs('tokenable');

            // Token label, for example "toadmobile".
            $table->text('name');

            // Hashed token value stored securely.
            $table->string('token', 64)->unique();

            // JSON-like abilities stored as text by Sanctum.
            $table->text('abilities')->nullable();

            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();

            $table->timestamps();
        });
    }

    /**
     * Drop Sanctum tokens table.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
    }
};
