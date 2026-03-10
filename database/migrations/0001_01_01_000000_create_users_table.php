<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the default Laravel authentication/session tables.
     *
     * Tables created:
     * - users
     * - password_reset_tokens
     * - sessions
     *
     * In this project, these tables are mostly standard Laravel foundation
     * tables and are separate from FakeDriver mobile authentication.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Basic user identity fields for standard Laravel auth.
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            // Standard "remember me" token for session auth.
            $table->rememberToken();

            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            // Email acts as primary key for password reset flow.
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            // Session ID is the primary key.
            $table->string('id')->primary();

            // Optional link to standard users table.
            $table->foreignId('user_id')->nullable()->index();

            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Serialized session payload.
            $table->longText('payload');

            // Used by Laravel session garbage collection / expiry logic.
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migration in dependency-safe order.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
