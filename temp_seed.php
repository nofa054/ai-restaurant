<?php
use App\Models\User;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\DailySale;
use App\Models\Review;
use Carbon\Carbon;

// Cari user Nofa
$user = User::where('email', 'nofaamanda749@gmail.com')->first();
if ($user) {
    // 2. Create Categories
    $catUtama = Category::create(['user_id' => $user->id, 'name' => 'Makanan Utama', 'icon' => '🍛']);
    $catSnack = Category::create(['user_id' => $user->id, 'name' => 'Snack & Appetizer', 'icon' => '🍟']);
    $catMinum = Category::create(['user_id' => $user->id, 'name' => 'Minuman', 'icon' => '🍹']);
    $catDessert = Category::create(['user_id' => $user->id, 'name' => 'Dessert', 'icon' => '🍰']);

    // 3. Create Menu Items
    $menus = [
        ['cat' => $catUtama, 'name' => 'Nasi Goreng Spesial', 'price' => 35000, 'desc' => 'Nasi goreng dengan bumbu rahasia keluarga, disajikan dengan telur, ayam, dan kerupuk.', 'ingredients' => 'Nasi, telur, ayam, bumbu rahasia'],
        ['cat' => $catUtama, 'name' => 'Mie Goreng Seafood', 'price' => 45000, 'desc' => 'Mie kenyal digoreng dengan cumi, udang, dan bakso ikan.', 'ingredients' => 'Mie, udang, cumi, bakso ikan'],
        ['cat' => $catSnack, 'name' => 'Kentang Goreng Keju', 'price' => 25000, 'desc' => 'Kentang goreng renyah disiram saus keju lumer.', 'ingredients' => 'Kentang, saus keju, parsley'],
        ['cat' => $catMinum, 'name' => 'Es Teh Manis', 'price' => 10000, 'desc' => 'Teh melati segar dengan gula asli.', 'ingredients' => 'Teh melati, gula, es'],
        ['cat' => $catDessert, 'name' => 'Pudding Coklat', 'price' => 15000, 'desc' => 'Pudding coklat lembut dengan vla vanilla.', 'ingredients' => 'Coklat, susu, vla vanilla'],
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
        $salesCount = rand(2, 5);
        $shuffledMenus = collect($createdMenus)->shuffle()->take($salesCount);

        foreach ($shuffledMenus as $menu) {
            $baseQty = rand(1, 10);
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
        ['name' => 'Andi', 'rating' => 5, 'text' => 'Enak banget makanannya, recommended!'],
        ['name' => 'Budi', 'rating' => 4, 'text' => 'Pelayanan cepat, rasa enak, tapi tempat agak sempit.'],
        ['name' => 'Citra', 'rating' => 5, 'text' => 'Nasi gorengnya juara!'],
        ['name' => 'Deni', 'rating' => 3, 'text' => 'Es tehnya kurang manis.'],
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
    echo "Dummy data seeded for nofaamanda749@gmail.com";
} else {
    echo "User not found.";
}
