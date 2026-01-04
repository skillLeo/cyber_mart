<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            CategorySeeder::class,
            UserSeeder::class,
            ProductSeeder::class,
            OrderSeeder::class, // Add this
        ]);

        $this->command->info('');
        $this->command->info('=============================================');
        $this->command->info('Database seeded successfully!');
        $this->command->info('=============================================');
        $this->command->info('');
        $this->command->info('Login Credentials:');
        $this->command->info('');
        $this->command->info('SUPER ADMIN:');
        $this->command->info('Email: softdev.571@gmail.com');
        $this->command->info('Password: softdev.571@gmail.com');
        $this->command->info('');
        $this->command->info('SELLERS:');
        $this->command->info('Email: seller1@gmail.com / aaaaaaaa');
        $this->command->info('Email: seller2@gmail.com / aaaaaaaa');
        $this->command->info('');
        $this->command->info('BUYERS:');
        $this->command->info('Email: buyer1@gmail.com / aaaaaaaa');
        $this->command->info('Email: buyer2@gmail.com / aaaaaaaa');
        $this->command->info('');
        $this->command->info('DATA SUMMARY:');
        $this->command->info('- 8 Categories');
        $this->command->info('- 11 Products (5 from Seller1, 6 from Seller2)');
        $this->command->info('- 4 Orders (2 from Buyer1, 2 from Buyer2)');
        $this->command->info('=============================================');
    }
}