<?php
use App\Models\User;
use App\Models\MenuItem;

$user = User::where('email', 'nofaamanda749@gmail.com')->first();
if ($user) {
    $menus = MenuItem::where('user_id', $user->id)->get();
    
    // Mapping makanan ke query Unsplash
    $images = [
        'Nasi Goreng' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=500&q=80', // Nasi goreng
        'Mie Goreng' => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&w=500&q=80', // Mie goreng
        'Kentang' => 'https://images.unsplash.com/photo-1576107232684-1279f3908594?auto=format&fit=crop&w=500&q=80', // Fries
        'Es Teh' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=500&q=80', // Iced tea
        'Pudding' => 'https://images.unsplash.com/photo-1579954115545-a95591f28bfc?auto=format&fit=crop&w=500&q=80', // Pudding/Dessert
    ];

    foreach ($menus as $menu) {
        $foundImage = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=500&q=80'; // Default food image
        foreach ($images as $key => $url) {
            if (stripos($menu->name, $key) !== false) {
                $foundImage = $url;
                break;
            }
        }
        $menu->update(['image_url' => $foundImage]);
    }
    echo "Images updated successfully for nofaamanda749@gmail.com.";
} else {
    echo "User not found.";
}
