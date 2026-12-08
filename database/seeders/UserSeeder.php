<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@gmail.com'], [
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => 'password',
            'phone' => '9800000000',
            'role' => 'admin',
        ]);

        User::updateOrCreate(['email' => 'guest@gmail.com'], [
            'name' => 'John Guest',
            'email' => 'guest@gmail.com',
            'password' => 'password',
            'phone' => '9800000001',
            'role' => 'guest',
        ]);

        User::updateOrCreate(['email' => 'guest2@gmail.com'], [
            'name' => 'Jane Guest',
            'email' => 'guest2@gmail.com',
            'password' => 'password',
            'phone' => '9800000002',
            'role' => 'guest',
        ]);

        $names = [
            'Emma Wilson', 'Liam Brown', 'Olivia Davis', 'Noah Miller', 'Ava Garcia',
            'Ethan Martinez', 'Sophia Anderson', 'Mason Taylor', 'Mia Thomas', 'Lucas Jackson',
            'Amelia White', 'James Harris', 'Harper Martin', 'Benjamin Thompson', 'Evelyn Moore',
            'Henry Clark', 'Camila Lewis', 'Alexander Walker', 'Sofia Hall', 'Daniel Allen',
            'Aria Young', 'Matthew King', 'Scarlett Wright', 'Jackson Scott', 'Nora Green',
            'Sebastian Baker', 'Layla Adams', 'Jack Nelson', 'Chloe Carter', 'Owen Mitchell',
        ];

        foreach ($names as $index => $name) {
            $suffix = $index + 3;
            User::updateOrCreate(['email' => "guest{$suffix}@gmail.com"], [
                'name' => $name,
                'email' => "guest{$suffix}@gmail.com",
                'password' => 'password',
                'phone' => '980000'.str_pad((string) ($suffix + 3), 4, '0', STR_PAD_LEFT),
                'role' => 'guest',
            ]);
        }
    }
}
