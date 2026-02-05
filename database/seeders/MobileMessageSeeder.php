<?php

namespace Database\Seeders;

use App\Models\FakeDriver;
use App\Models\MobileMessage;
use Illuminate\Database\Seeder;

class MobileMessageSeeder extends Seeder
{
    public function run(): void
    {
        // Broadcast: Safety Reminder
        MobileMessage::create([
            'title' => 'Safety Reminder',
            'body' => 'Wear PPE at all times while on site.',
            'broadcast' => true,
            'severity' => 'warning',
            'is_active' => true,
        ]);

        // Targeted: Route Change (assigned to specific drivers)
        $targeted = MobileMessage::create([
            'title' => 'Route Change',
            'body' => 'Do NOT enter Gate B. Use Gate A only until further notice.',
            'broadcast' => false,
            'severity' => 'critical',
            'is_active' => true,
        ]);

        $phones = ['+15550000001', '+15550000002'];
        $driverIds = FakeDriver::whereIn('phone', $phones)->pluck('id')->all();

        if (!empty($driverIds)) {
            $targeted->recipients()->syncWithoutDetaching($driverIds);
        }

        // MOTD (broadcast) - Robin's test messages
        $motd = [
            "Embrace the void; conquer the code.",
            "Quantum flux: your legend ignites.",
            "Pixels pulse with infinite potential.",
            "Forge empires from fleeting bytes.",
            "Stars align for the unyielding.",
            "Awaken algorithms, shatter limits.",
            "Defy entropy; dominate the grid.",
            "Echoes of eternity in every clash.",
            "Unleash the unreal; seize the infinite.",
            "Where code meets cosmos, victory reigns.",
        ];

        foreach ($motd as $text) {
            MobileMessage::create([
                'title' => 'MOTD',
                'body' => $text,
                'broadcast' => true,
                'severity' => 'info',
                'is_active' => true,
            ]);
        }
    }
}
