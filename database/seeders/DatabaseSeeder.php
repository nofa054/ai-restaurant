<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\DailySale;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Get All Users, or Create Demo User if none exist
        $users = User::all();
        if ($users->isEmpty()) {
            $users->push(User::create([
                'name' => 'Demo Resto Owner',
                'email' => 'admin@resto.com',
                'password' => Hash::make('password'),
                'restaurant_name' => 'Bistro AI Nusantara',
            ]));
        }

        foreach ($users as $user) {
            // Skip if user already has categories (meaning they were already seeded)
            if (Category::where('user_id', $user->id)->exists()) {
                continue;
            }

            // 2. Create Categories
            $catUtama = Category::create(['user_id' => $user->id, 'name' => 'Makanan Utama', 'icon' => '🍛']);
            $catSnack = Category::create(['user_id' => $user->id, 'name' => 'Snack & Appetizer', 'icon' => '🍟']);
            $catMinum = Category::create(['user_id' => $user->id, 'name' => 'Minuman', 'icon' => '🍹']);
            $catDessert = Category::create(['user_id' => $user->id, 'name' => 'Dessert', 'icon' => '🍰']);

            // 3. Create Menu Items
            $menus = [
                ['cat' => $catUtama, 'name' => 'Nasi Goreng Truffle', 'price' => 45000, 'desc' => 'Perpaduan klasik nasi goreng khas Nusantara dengan aroma mewah dari jamur truffle hitam, disajikan dengan telur mata sapi setengah matang dan kerupuk udang renyah.', 'ingredients' => 'Nasi putih, bumbu rahasia, jamur truffle, telur, ayam suwir'],
                ['cat' => $catUtama, 'name' => 'Wagyu Beef Bowl', 'price' => 75000, 'desc' => 'Irisan daging sapi Wagyu premium yang dimasak dengan saus yakiniku manis gurih, disajikan di atas nasi hangat pulen dengan taburan daun bawang dan wijen sangrai.', 'ingredients' => 'Daging wagyu, saus yakiniku, bawang bombay, nasi jepang'],
                ['cat' => $catUtama, 'name' => 'Spaghetti Aglio Olio Seafood', 'price' => 60000, 'desc' => 'Pasta al dente yang ditumis dengan olive oil, bawang putih, dan chili flakes, dilengkapi dengan udang segar dan cumi kenyal.', 'ingredients' => 'Spaghetti, udang, cumi, bawang putih, olive oil, cabai'],
                ['cat' => $catSnack, 'name' => 'Truffle French Fries', 'price' => 35000, 'desc' => 'Kentang goreng renyah bumbu truffle oil dan taburan keju parmesan.', 'ingredients' => 'Kentang, truffle oil, keju parmesan'],
                ['cat' => $catSnack, 'name' => 'Chicken Wings Garlic Parmesan', 'price' => 40000, 'desc' => 'Sayap ayam goreng renyah yang dilumuri saus bawang putih dan keju parmesan gurih.', 'ingredients' => 'Sayap ayam, bawang putih, parmesan, butter'],
                ['cat' => $catMinum, 'name' => 'Signature Matcha Latte', 'price' => 30000, 'desc' => 'Bubuk matcha premium Jepang dipadukan dengan susu segar dan sedikit madu.', 'ingredients' => 'Matcha powder, susu segar, madu'],
                ['cat' => $catMinum, 'name' => 'Artisan Iced Tea', 'price' => 20000, 'desc' => 'Teh hitam premium yang diseduh dingin dengan tambahan irisan lemon segar dan daun mint.', 'ingredients' => 'Teh hitam, lemon, daun mint'],
                ['cat' => $catDessert, 'name' => 'Classic Tiramisu', 'price' => 40000, 'desc' => 'Dessert klasik Italia dengan lapisan ladyfingers yang direndam espresso, dilapisi krim mascarpone lembut dan taburan cokelat bubuk.', 'ingredients' => 'Mascarpone, ladyfingers, espresso, cocoa powder'],
            ];

            $createdMenus = [];
            foreach ($menus as $m) {
                $createdMenus[] = MenuItem::create([
                    'user_id' => $user->id,
                    'category_id' => $m['cat']->id,
                    'name' => $m['name'],
                    'description' => $m['desc'],
                    'ingredients' => $m['ingredients'],
                    'price' => $m['price'],
                    'is_available' => true,
                ]);
            }

            // 4. Create Daily Sales for the last 7 days
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                
                // Randomly sell 3-6 items per day
                $salesCount = rand(3, 6);
                $shuffledMenus = collect($createdMenus)->shuffle()->take($salesCount);

                foreach ($shuffledMenus as $menu) {
                    // Wagyu and Nasi Goreng sell more
                    $baseQty = str_contains($menu->name, 'Wagyu') || str_contains($menu->name, 'Nasi Goreng') ? rand(5, 15) : rand(1, 8);
                    
                    DailySale::create([
                        'user_id' => $user->id,
                        'menu_item_id' => $menu->id,
                        'quantity' => $baseQty,
                        'total_price' => $menu->price * $baseQty,
                        'sold_at' => $date,
                    ]);
                }
            }

            // 5. Create Reviews
            $reviews = [
                ['name' => 'Andi Pratama', 'rating' => 5, 'text' => 'Nasi Goreng Truffle-nya juara! Aromanya benar-benar mewah dan porsinya pas. Pelayanan juga cepat.'],
                ['name' => 'Siti Aminah', 'rating' => 4, 'text' => 'Makanannya enak, terutama Wagyu Beef Bowl. Dagingnya empuk banget. Cuma sayang tempatnya agak sempit kalau lagi ramai.'],
                ['name' => 'Budi Santoso', 'rating' => 5, 'text' => 'Spaghetti Aglio Olio-nya perfect! Seafoodnya segar dan nggak amis. Pasti bakal balik lagi ke sini.'],
                ['name' => 'Rina Wijaya', 'rating' => 3, 'text' => 'Matcha Latte-nya agak terlalu manis buat saya, mungkin next time harus request less sugar. Chicken wings-nya lumayan.'],
                ['name' => 'Kevin Julio', 'rating' => 5, 'text' => 'Tiramisu terbaik yang pernah saya makan! Krimnya lembut banget. Recommended buat dessert.'],
                ['name' => 'Dewi Lestari', 'rating' => 4, 'text' => 'Semua makanan yang dipesan enak-enak. Harga sesuai dengan kualitas. Toiletnya tolong lebih sering dibersihkan ya.'],
                ['name' => 'Faisal Rahman', 'rating' => 2, 'text' => 'Kecewa dengan pelayanan hari ini, nunggu makanan datang hampir 45 menit padahal tidak terlalu ramai.'],
            ];

            foreach ($reviews as $r) {
                Review::create([
                    'user_id' => $user->id,
                    'customer_name' => $r['name'],
                    'rating' => $r['rating'],
                    'review_text' => $r['text'],
                    'created_at' => Carbon::now()->subDays(rand(1, 10)),
                ]);
            }
        }
    }
}
