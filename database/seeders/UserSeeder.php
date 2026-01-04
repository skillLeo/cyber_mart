<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Clear existing users (except super admin with id 1)
        DB::table('users')->where('id', '>', 1)->delete();

        // Sellers
        $sellers = [
            [
                'name' => 'Seller One',
                'email' => 'seller1@gmail.com',
                'phone' => '+1234567891',
                'address' => '456 Seller Street, Los Angeles, CA 90001',
                'usertype' => 1,
                'password' => Hash::make('seller1@gmail.com'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Seller Two',
                'email' => 'seller2@gmail.com',
                'phone' => '+1234567892',
                'address' => '789 Vendor Avenue, Miami, FL 33101',
                'usertype' => 1,
                'password' => Hash::make('seller2@gmail.com'),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($sellers as $seller) {
            User::create($seller);
        }

        // Buyers
        $buyers = [
            [
                'name' => 'Buyer One',
                'email' => 'buyer1@gmail.com',
                'phone' => '+1234567893',
                'address' => '111 Customer Road, Boston, MA 02101',
                'usertype' => 0,
                'password' => Hash::make('buyer1@gmail.com'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Buyer Two',
                'email' => 'buyer2@gmail.com',
                'phone' => '+1234567894',
                'address' => '222 Shopper Lane, Seattle, WA 98101',
                'usertype' => 0,
                'password' => Hash::make('buyer2@gmail.com'),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($buyers as $buyer) {
            User::create($buyer);
        }

        $this->command->info('Users seeded successfully!');
        $this->command->info('Sellers: seller1@gmail.com, seller2@gmail.com / aaaaaaaa');
        $this->command->info('Buyers: buyer1@gmail.com, buyer2@gmail.com / aaaaaaaa');
    }
}