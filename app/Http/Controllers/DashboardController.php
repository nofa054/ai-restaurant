<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalMenu = $user->menuItems()->count();
        
        $today = Carbon::today();
        $salesToday = $user->dailySales()
            ->whereDate('sold_at', $today)
            ->sum('total_price');
            
        $averageRating = $user->reviews()->avg('rating') ?? 0;
        $totalReviews = $user->reviews()->count();

        // Get 5 recent sales
        $recentSales = $user->dailySales()
            ->with('menuItem')
            ->latest('sold_at')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalMenu', 
            'salesToday', 
            'averageRating', 
            'totalReviews',
            'recentSales'
        ));
    }
}
