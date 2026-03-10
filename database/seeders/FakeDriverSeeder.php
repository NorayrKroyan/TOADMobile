<?php

namespace Database\Seeders;

use App\Models\FakeDriver;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FakeDriverSeeder extends Seeder
{
    /**
     * Seed test drivers for the mobile API.
     *
     * Functionality:
     * - Creates or updates a known list of test drivers.
     * - Stores PIN securely using Hash::make().
     * - Ensures is_active is true for testing.
     *
     * updateOrCreate is used so the seeder can be safely re-run.
     */
    public function run(): void
    {
        $drivers = [
            ['name' => 'Test Driver 1', 'phone' => '+15550000001', 'pin' => '1234'],
            ['name' => 'Test Driver 2', 'phone' => '+15550000002', 'pin' => '2345'],
            ['name' => 'Test Driver 3', 'phone' => '+15550000003', 'pin' => '3456'],
            ['name' => 'Test Driver 4', 'phone' => '+15550000004', 'pin' => '4567'],
            ['name' => 'Test Driver 5', 'phone' => '+15550000005', 'pin' => '5678'],
        ];

        foreach ($drivers as $d) {
            FakeDriver::updateOrCreate(
                ['phone' => $d['phone']],
                [
                    'name' => $d['name'],
                    'pin_hash' => Hash::make($d['pin']),
                    'is_active' => true,
                ]
            );
        }
    }
}
