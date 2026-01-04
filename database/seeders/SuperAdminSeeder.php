<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'softdev.571@gmail.com',
            'phone' => '1234567890',
            'address' => 'Admin Office',
            'usertype' => 2,
            'password' => Hash::make('softdev.571@gmail.com'),
            'email_verified_at' => now(),
        ]);

        $this->command->info('Super Admin created successfully!');
        $this->command->info('Email: softdev.571@gmail.com');
        $this->command->info('Password: softdev.571@gmail.com');
    }
}