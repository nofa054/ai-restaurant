<?php

namespace App\Http\Controllers;

use App\Models\DailySale;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class DailySaleController extends Controller
{
    public function index(Request $request)
    {
        $sales = $request->user()->dailySales()->with('menuItem')->latest('sold_at')->get();
        return view('sales.index', compact('sales'));
    }

    public function create(Request $request)
    {
        $menuItems = $request->user()->menuItems()->where('is_available', true)->get();
        return view('sales.input', compact('menuItems'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:1',
            'sold_at' => 'required|date',
        ]);

        $menuItem = MenuItem::findOrFail($validated['menu_item_id']);
        
        $request->user()->dailySales()->create([
            'menu_item_id' => $menuItem->id,
            'quantity' => $validated['quantity'],
            'total_price' => $menuItem->price * $validated['quantity'],
            'sold_at' => $validated['sold_at'],
        ]);

        return redirect()->route('sales.index')->with('success', 'Penjualan berhasil dicatat.');
    }

    public function destroy(DailySale $sale)
    {
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Catatan penjualan berhasil dihapus.');
    }
}
