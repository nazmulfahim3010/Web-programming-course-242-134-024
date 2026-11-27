<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Listing;
use App\Models\PurchaseRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $farmers = collect([
            ['Abdul Karim', 'farmer1@krishiconnect.test', 'Rajshahi', 'Rajshahi'],
            ['Rahima Begum', 'farmer2@krishiconnect.test', 'Khulna', 'Jashore'],
            ['Jamal Uddin', 'farmer3@krishiconnect.test', 'Rangpur', 'Dinajpur'],
        ])->map(fn ($f) => User::firstOrCreate(['email' => $f[1]], [
            'name' => $f[0], 'password' => 'password', 'role' => User::ROLE_FARMER,
            'phone' => '0171'.random_int(1000000, 9999999), 'division' => $f[2], 'district' => $f[3],
            'bio' => 'Small-scale farmer growing seasonal crops in '.$f[3].'.',
        ]));

        $buyers = collect([
            ['Salma Traders', 'buyer1@krishiconnect.test', 'Dhaka', 'Dhaka'],
            ['Green Basket Grocery', 'buyer2@krishiconnect.test', 'Chattogram', 'Chattogram'],
        ])->map(fn ($b) => User::firstOrCreate(['email' => $b[1]], [
            'name' => $b[0], 'password' => 'password', 'role' => User::ROLE_BUYER,
            'phone' => '0181'.random_int(1000000, 9999999), 'division' => $b[2], 'district' => $b[3],
            'business_name' => $b[0],
        ]));

        $products = [
            ['Fresh Potatoes (Diamond)', 'Vegetables', 'kg', 28, 2000],
            ['Himsagar Mangoes', 'Fruits', 'kg', 120, 800],
            ['Miniket Rice', 'Grains and Rice', 'kg', 65, 5000],
            ['Red Lentils (Masoor)', 'Pulses', 'kg', 110, 600],
            ['Country Onions', 'Spices', 'kg', 55, 1500],
            ['Rui Fish (Fresh)', 'Fish', 'kg', 280, 300],
            ['Raw Milk', 'Dairy', 'litre', 75, 400],
            ['Farm Eggs', 'Poultry', 'dozen', 135, 250],
            ['Brinjal (Eggplant)', 'Vegetables', 'kg', 35, 900],
        ];

        foreach ($products as $i => [$title, $cat, $unit, $price, $qty]) {
            $farmer = $farmers[$i % $farmers->count()];
            Listing::firstOrCreate(['title' => $title, 'user_id' => $farmer->id], [
                'category_id' => Category::where('name', $cat)->value('id'),
                'description' => "Good quality {$title} directly from the farm. Price is an expected price and open to negotiation.",
                'quantity' => $qty, 'unit' => $unit, 'expected_price' => $price,
                'min_order_quantity' => 10, 'division' => $farmer->division, 'district' => $farmer->district,
                'available_from' => now()->addDays($i)->toDateString(), 'status' => Listing::STATUS_ACTIVE,
            ]);
        }

        $listing = Listing::first();
        if ($listing && $buyers->isNotEmpty()) {
            PurchaseRequest::firstOrCreate(
                ['listing_id' => $listing->id, 'buyer_id' => $buyers[0]->id],
                ['requested_quantity' => 100, 'buyer_message' => 'Need weekly supply for my shop.', 'status' => PurchaseRequest::STATUS_PENDING]
            );
        }
    }
}
