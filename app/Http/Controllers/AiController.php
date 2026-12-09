<?php

namespace App\Http\Controllers;

use App\Services\GeminiService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AiController extends Controller
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    public function generateMenuDescription(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'ingredients' => 'nullable|string',
        ]);

        $description = $this->gemini->generateMenuDescription(
            $request->name, 
            $request->ingredients ?? ''
        );

        return response()->json(['description' => $description]);
    }

    public function chat()
    {
        return view('ai.chat');
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'history' => 'nullable|array',
        ]);

        $user = $request->user();
        
        // Build System Context
        $last7Days = Carbon::today()->subDays(7);
        $sales = $user->dailySales()->with('menuItem')->whereDate('sold_at', '>=', $last7Days)->get();
        $reviews = $user->reviews()->latest()->take(20)->get();

        $context = "Anda adalah Asisten Bisnis AI (Konsultan AI) untuk restoran '{$user->restaurant_name}'. Jawab dengan ramah, suportif, dan actionable. Gunakan bahasa Indonesia yang luwes dan profesional.\n\n";

        if ($sales->isEmpty()) {
            $context .= "[DATA SIMULASI PENJUALAN MINGGU INI]\n- Nasi Goreng Spesial: Terjual 45 porsi (paling laris)\n- Es Teh Manis: Terjual 50 gelas\n- Ayam Bakar Madu: Terjual 10 porsi (menurun)\n\n";
        } else {
            $context .= "[DATA PENJUALAN MINGGU INI]\n";
            $salesSummary = [];
            foreach ($sales as $sale) {
                $menuName = $sale->menuItem->name;
                if (!isset($salesSummary[$menuName])) {
                    $salesSummary[$menuName] = 0;
                }
                $salesSummary[$menuName] += $sale->quantity;
            }
            foreach ($salesSummary as $menu => $qty) {
                $context .= "- {$menu}: Terjual {$qty} porsi\n";
            }
            $context .= "\n";
        }

        if ($reviews->isEmpty()) {
            $context .= "[DATA SIMULASI REVIEW PELANGGAN TERBARU]\n- Rating Rata-rata: 4.8/5\n- Pujian terbanyak: Rasa enak dan otentik.\n- Keluhan terbanyak: Suasana agak berisik saat jam makan siang.\n\n";
        } else {
            $context .= "[REVIEW PELANGGAN TERBARU]\n";
            foreach ($reviews as $review) {
                $context .= "- Rating {$review->rating}/5: \"{$review->review_text}\"\n";
            }
            $context .= "\n";
        }

        $context .= "Berdasarkan data di atas, bantu pengguna menjawab pertanyaannya atau berikan strategi bisnis yang relevan.";

        // Prepare History
        $history = $request->input('history', []);
        
        // Add current user message
        $history[] = ['role' => 'user', 'text' => $request->message];

        // Call Gemini
        $reply = $this->gemini->generateChat($history, $context);

        return response()->json(['reply' => $reply]);
    }
}
