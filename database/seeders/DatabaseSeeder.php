<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the application's seeders.
     *
     * Seed order:
     * 1) FakeDriverSeeder
     * 2) MobileMessageSeeder
     *
     * Drivers must exist first because targeted messages may link to them.
     */
    public function run(): void
    {
        $this->call([
            FakeDriverSeeder::class,
            MobileMessageSeeder::class,
        ]);
    }
}
