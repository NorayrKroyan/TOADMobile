<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Create fake_drivers table.
     *
     * Purpose:
     * - Stores mobile-driver identities used by the ToadMobile API.
     * - Drivers authenticate by phone + 4-digit PIN.
     * - PIN is never stored in plain text, only as pin_hash.
     *
     * Main fields:
     * - phone: login identifier
     * - pin_hash: hashed PIN for secure auth verification
     * - is_active: controls whether login is allowed
     * - last_login_at: last successful login timestamp
     */
    public function up(): void
    {
        Schema::create('fake_drivers', function (Blueprint $table) {
            $table->id();

            // Unique phone number used for login.
            $table->string('phone', 20)->unique();

            // Secure hashed 4-digit PIN.
            $table->string('pin_hash');

            // Optional display name.
            $table->string('name')->nullable();

            // Controls whether this driver can log in.
            $table->boolean('is_active')->default(true);

            // Updated on successful login.
            $table->timestamp('last_login_at')->nullable();

            $table->timestamps();

            // Helps filtering active drivers.
            $table->index(['is_active']);
        });
    }

    /**
     * Drop fake_drivers table.
     */
    public function down(): void
    {
        Schema::dropIfExists('fake_drivers');
    }
};
