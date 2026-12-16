<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@atelierlumiere.id'],
            [
                'name'     => 'Admin Atelier Lumière',
                'npm'      => 'ADM00001',
                'address'  => 'Sekretariat ATELIER LUMIÈRE',
                'phone'    => '081234567890',
                'password' => 'AdminAtelier2026!',
                'role'     => 'admin',
            ]
        );
    }
}