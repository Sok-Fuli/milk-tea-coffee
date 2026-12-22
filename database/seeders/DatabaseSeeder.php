<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@shop.local',
                'name' => 'Shop Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'loyalty_points' => 0,
            ],
            [
                'email' => 'staff@shop.local',
                'name' => 'Barista Staff',
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'loyalty_points' => 0,
            ],
            [
                'email' => 'customer@shop.local',
                'name' => 'Demo Customer',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'loyalty_points' => 100,
            ],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => $data['password'],
                ]
            );

            $user->forceFill([
                'role' => $data['role'],
                'loyalty_points' => $data['loyalty_points'],
            ])->save();
        }

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}