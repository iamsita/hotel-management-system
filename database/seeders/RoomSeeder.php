<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $types = ['single', 'double', 'suite', 'deluxe'];
        $prices = ['single' => 80, 'double' => 120, 'suite' => 220, 'deluxe' => 170];
        $capacities = ['single' => 1, 'double' => 2, 'suite' => 4, 'deluxe' => 3];

        for ($floor = 1; $floor <= 5; $floor++) {
            for ($i = 1; $i <= 8; $i++) {
                $type = $types[($floor + $i - 2) % count($types)];
                $roomNumber = $floor.str_pad((string) $i, 2, '0', STR_PAD_LEFT);
                Room::updateOrCreate(
                    ['room_number' => $roomNumber],
                    [
                        'type' => $type,
                        'capacity' => $capacities[$type],
                        'price_per_night' => $prices[$type],
                        'status' => 'available',
                        'floor' => $floor,
                    ]
                );
            }
        }
    }
}
