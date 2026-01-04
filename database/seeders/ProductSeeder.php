<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks and delete
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('products')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Get sellers
        $seller1 = User::where('email', 'seller1@gmail.com')->first();
        $seller2 = User::where('email', 'seller2@gmail.com')->first();

        // Seller 1 Products (Vehicles & Clothing)
        $seller1Products = [
            // Vehicles
            [
                'seller_id' => $seller1->id,
                'title' => '2023 Tesla Model 3 Performance',
                'description' => 'Brand new Tesla Model 3 Performance with autopilot, premium interior, 18-inch wheels, and full self-driving capability. Zero emissions, incredible acceleration, and cutting-edge technology.',
                'category' => 'Vehicles',
                'price' => 54990.00,
                'discount_price' => 51990.00,
                'quantity' => 3,
                'image' => 'car.jpeg',
                'tags' => 'electric, tesla, car, sedan, performance, eco-friendly',
                'status' => 'approved',
            ],
            [
                'seller_id' => $seller1->id,
                'title' => '2024 BMW X5 xDrive40i',
                'description' => 'Luxury SUV with premium leather seats, panoramic sunroof, advanced safety features, and powerful twin-turbo engine. Perfect for families who want comfort and performance.',
                'category' => 'Vehicles',
                'price' => 68900.00,
                'discount_price' => 65900.00,
                'quantity' => 2,
                'image' => 'car1.jpeg',
                'tags' => 'bmw, suv, luxury, family car, premium',
                'status' => 'approved',
            ],
            [
                'seller_id' => $seller1->id,
                'title' => '2023 Mercedes-Benz C-Class',
                'description' => 'Elegant and sophisticated sedan with advanced MBUX infotainment, LED lighting, premium sound system, and exceptional German engineering. Low mileage, one owner.',
                'category' => 'Vehicles',
                'price' => 47500.00,
                'discount_price' => 44500.00,
                'quantity' => 4,
                'image' => 'car3.jpeg',
                'tags' => 'mercedes, sedan, luxury, german, premium',
                'status' => 'approved',
            ],
            // Clothing
            [
                'seller_id' => $seller1->id,
                'title' => 'Premium Cotton T-Shirt Collection',
                'description' => '100% organic cotton t-shirts in various colors. Super soft, breathable, and durable. Perfect for everyday wear. Available in sizes S to XXL. Machine washable.',
                'category' => 'Clothing & Fashion',
                'price' => 29.99,
                'discount_price' => 19.99,
                'quantity' => 150,
                'image' => 'cloth.jpeg',
                'tags' => 'tshirt, cotton, casual, comfortable, organic',
                'status' => 'approved',
            ],
            [
                'seller_id' => $seller1->id,
                'title' => 'Designer Dress Collection',
                'description' => 'Elegant designer dresses for special occasions. High-quality fabric, modern cuts, and sophisticated designs. Perfect for parties, weddings, or formal events.',
                'category' => 'Clothing & Fashion',
                'price' => 149.99,
                'discount_price' => 99.99,
                'quantity' => 75,
                'image' => 'clothes1.jpeg',
                'tags' => 'dress, formal, designer, elegant, party wear',
                'status' => 'approved',
            ],
        ];

        foreach ($seller1Products as $product) {
            Product::create($product);
        }

        // Seller 2 Products (Clothing & Home)
        $seller2Products = [
            // Clothing
            [
                'seller_id' => $seller2->id,
                'title' => 'Casual Shirt & Pants Combo',
                'description' => 'Stylish casual wear combo with premium quality shirts and comfortable pants. Perfect blend of style and comfort for everyday wear or casual outings.',
                'category' => 'Clothing & Fashion',
                'price' => 89.99,
                'discount_price' => 69.99,
                'quantity' => 100,
                'image' => 'clothes2.jpeg',
                'tags' => 'casual, combo, shirt, pants, comfortable',
                'status' => 'approved',
            ],
            // Home Products
            [
                'seller_id' => $seller2->id,
                'title' => 'Modern Living Room Furniture Set',
                'description' => 'Complete living room furniture set including sofa, coffee table, and side tables. Contemporary design with premium upholstery and solid wood frame. Easy assembly.',
                'category' => 'Home & Garden',
                'price' => 1299.99,
                'discount_price' => 999.99,
                'quantity' => 15,
                'image' => 'home.jpeg',
                'tags' => 'furniture, living room, sofa, modern, home decor',
                'status' => 'approved',
            ],
            [
                'seller_id' => $seller2->id,
                'title' => 'Luxury Bedroom Set',
                'description' => 'Complete bedroom furniture including king-size bed, nightstands, and dresser. Elegant design with high-quality materials. Includes premium mattress.',
                'category' => 'Home & Garden',
                'price' => 2499.99,
                'discount_price' => 1999.99,
                'quantity' => 10,
                'image' => 'home1.jpeg',
                'tags' => 'bedroom, bed, furniture, luxury, mattress',
                'status' => 'approved',
            ],
            [
                'seller_id' => $seller2->id,
                'title' => 'Contemporary Dining Set',
                'description' => 'Beautiful dining table with 6 chairs. Solid wood construction with elegant finish. Perfect for family dinners and entertaining guests.',
                'category' => 'Home & Garden',
                'price' => 899.99,
                'discount_price' => 699.99,
                'quantity' => 20,
                'image' => 'home2.jpeg',
                'tags' => 'dining, table, chairs, furniture, family',
                'status' => 'approved',
            ],
            [
                'seller_id' => $seller2->id,
                'title' => 'Home Office Workstation',
                'description' => 'Complete home office setup with ergonomic desk, comfortable chair, and storage cabinets. Perfect for remote work. Built-in cable management.',
                'category' => 'Home & Garden',
                'price' => 699.99,
                'discount_price' => 549.99,
                'quantity' => 25,
                'image' => 'home3.jpeg',
                'tags' => 'office, desk, chair, workstation, ergonomic',
                'status' => 'approved',
            ],
            [
                'seller_id' => $seller2->id,
                'title' => 'Outdoor Patio Furniture',
                'description' => 'Weather-resistant patio furniture set with cushioned seating. Includes outdoor sofa, chairs, and coffee table. Perfect for backyard entertaining.',
                'category' => 'Home & Garden',
                'price' => 1599.99,
                'discount_price' => 1299.99,
                'quantity' => 12,
                'image' => 'home4.jpeg',
                'tags' => 'outdoor, patio, garden, furniture, weather-resistant',
                'status' => 'approved',
            ],
        ];

        foreach ($seller2Products as $product) {
            Product::create($product);
        }

        $this->command->info('Products seeded successfully!');
        $this->command->info('- Seller 1: 5 products (3 Vehicles + 2 Clothing)');
        $this->command->info('- Seller 2: 6 products (1 Clothing + 5 Home)');
    }
}