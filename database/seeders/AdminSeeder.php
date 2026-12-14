<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@cisconetriders.test'],
            ['name' => 'Admin Netriders', 'password' => 'admin12345', 'role' => 'admin']
        );
    }
}