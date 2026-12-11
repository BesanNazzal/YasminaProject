<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'agent1@yasmina.com'],
            [
                'name' => 'Agent1',
                'password' => Hash::make('Agent@12345'),
                'role' => 'agent',
            ]
        );

        User::updateOrCreate(
            ['email' => 'agent2@yasmina.com'],
            [
                'name' => 'Agent2',
                'password' => Hash::make('Agent@12345'),
                'role' => 'agent',
            ]
        );

        User::updateOrCreate(
            ['email' => 'manager@yasmina.com'],
            [
                'name' => 'Besan',
                'password' => Hash::make('Manager@12345'),
                'role' => 'manager',
            ]
        );
    }
}
