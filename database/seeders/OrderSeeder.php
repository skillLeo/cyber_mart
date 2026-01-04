<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks and delete
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('orders')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Get buyers and products
        $buyer1 = User::where('email', 'buyer1@gmail.com')->first();
        $buyer2 = User::where('email', 'buyer2@gmail.com')->first();

        // Get some products
        $teslaProduct = Product::where('title', 'LIKE', '%Tesla%')->first();
        $clothProduct = Product::where('title', 'LIKE', '%T-Shirt%')->first();
        $homeProduct = Product::where('title', 'LIKE', '%Living Room%')->first();
        $diningProduct = Product::where('title', 'LIKE', '%Dining%')->first();

        // Orders for Buyer 1
        if ($buyer1 && $teslaProduct) {
            Order::create([
                'user_id' => $buyer1->id,
                'seller_id' => $teslaProduct->seller_id,
                'product_id' => $teslaProduct->id,
                'name' => $buyer1->name,
                'email' => $buyer1->email,
                'phone' => $buyer1->phone,
                'address' => $buyer1->address,
                'product_title' => $teslaProduct->title,
                'quantity' => 1,
                'price' => $teslaProduct->discount_price,
                'image' => $teslaProduct->image,
                'tracking_id' => 'TRK' . strtoupper(Str::random(10)),
                'delivery_status' => 'pending',
                'payment_status' => 'cash_on_delivery',
                'created_at' => now()->subDays(2),
            ]);
        }

        if ($buyer1 && $clothProduct) {
            Order::create([
                'user_id' => $buyer1->id,
                'seller_id' => $clothProduct->seller_id,
                'product_id' => $clothProduct->id,
                'name' => $buyer1->name,
                'email' => $buyer1->email,
                'phone' => $buyer1->phone,
                'address' => $buyer1->address,
                'product_title' => $clothProduct->title,
                'quantity' => 3,
                'price' => $clothProduct->discount_price * 3,
                'image' => $clothProduct->image,
                'tracking_id' => 'TRK' . strtoupper(Str::random(10)),
                'delivery_status' => 'ongoing',
                'payment_status' => 'cash_on_delivery',
                'created_at' => now()->subDays(1),
            ]);
        }

        // Orders for Buyer 2
        if ($buyer2 && $homeProduct) {
            Order::create([
                'user_id' => $buyer2->id,
                'seller_id' => $homeProduct->seller_id,
                'product_id' => $homeProduct->id,
                'name' => $buyer2->name,
                'email' => $buyer2->email,
                'phone' => $buyer2->phone,
                'address' => $buyer2->address,
                'product_title' => $homeProduct->title,
                'quantity' => 1,
                'price' => $homeProduct->discount_price,
                'image' => $homeProduct->image,
                'tracking_id' => 'TRK' . strtoupper(Str::random(10)),
                'delivery_status' => 'completed',
                'payment_status' => 'paid',
                'created_at' => now()->subDays(5),
            ]);
        }

        if ($buyer2 && $diningProduct) {
            Order::create([
                'user_id' => $buyer2->id,
                'seller_id' => $diningProduct->seller_id,
                'product_id' => $diningProduct->id,
                'name' => $buyer2->name,
                'email' => $buyer2->email,
                'phone' => $buyer2->phone,
                'address' => $buyer2->address,
                'product_title' => $diningProduct->title,
                'quantity' => 1,
                'price' => $diningProduct->discount_price,
                'image' => $diningProduct->image,
                'tracking_id' => 'TRK' . strtoupper(Str::random(10)),
                'delivery_status' => 'pending',
                'payment_status' => 'cash_on_delivery',
                'created_at' => now()->subHours(6),
            ]);
        }

        $this->command->info('Orders seeded successfully!');
        $this->command->info('- Buyer 1: 2 orders');
        $this->command->info('- Buyer 2: 2 orders');
    }
}