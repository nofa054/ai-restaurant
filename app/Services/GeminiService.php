<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = (string) config('services.gemini.api_key', '');
    }

    /**
     * Send a prompt to Gemini API and return the text response.
     */
    public function generate(string $prompt): string
    {
        if (empty($this->apiKey)) {
            return '⚠️ Gemini API Key belum dikonfigurasi. Silakan set GEMINI_API_KEY di file .env Anda.';
        }

        try {
            $response = Http::timeout(30)->post($this->baseUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    ['parts' => [['text' => $prompt]]]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 1024,
                ],
            ]);

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text', 'Tidak ada respons dari AI.');
            }

            Log::error('Gemini API Error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return '❌ Error dari Gemini API (HTTP ' . $response->status() . '). Periksa API Key Anda.';
        } catch (\Exception $e) {
            Log::error('Gemini API Exception', ['message' => $e->getMessage()]);
            return '❌ Gagal terhubung ke Gemini API: ' . $e->getMessage();
        }
    }

    /**
     * Generate an attractive menu description.
     */
    public function generateMenuDescription(string $menuName, string $ingredients = ''): string
    {
        $prompt = "Kamu adalah copywriter restoran profesional. Buatkan deskripsi menu makanan/minuman yang menarik, menggugah selera, dan profesional dalam Bahasa Indonesia (2-3 kalimat).

Nama Menu: {$menuName}
" . ($ingredients ? "Bahan Utama: {$ingredients}" : '') . "

Buatkan deskripsi yang:
- Menggugah selera dan membuat pembaca ingin memesan
- Menyebutkan tekstur, rasa, atau cara penyajian
- Singkat tapi powerful (maksimal 3 kalimat)

Jawab dengan deskripsi saja, tanpa tambahan apapun.";

        return $this->generate($prompt);
    }

    /**
     * Generate sales insights from daily sales data.
     */
    public function generateSalesInsight(array $salesData): string
    {
        $salesText = '';
        foreach ($salesData as $item) {
            $salesText .= "- {$item['name']}: terjual {$item['quantity']} porsi (Rp " . number_format($item['revenue'], 0, ',', '.') . ")\n";
        }

        $prompt = "Kamu adalah konsultan bisnis restoran. Analisis data penjualan 7 hari terakhir berikut dan berikan insight dalam Bahasa Indonesia:

DATA PENJUALAN:
{$salesText}

Berikan analisis dengan format:
📊 **RINGKASAN PENJUALAN**
- Menu paling laris dan alasannya
- Menu yang kurang laku

🔮 **PREDIKSI BESOK**
- Menu yang kemungkinan laris besok
- Alasan prediksi

💡 **SARAN OPERASIONAL**
- Saran stok bahan yang perlu disiapkan
- Rekomendasi aksi untuk meningkatkan penjualan

Jawab ringkas dan actionable.";

        return $this->generate($prompt);
    }

    /**
     * Generate a review summary from customer reviews.
     */
    public function generateReviewSummary(array $reviews): string
    {
        $reviewText = '';
        foreach ($reviews as $review) {
            $reviewText .= "- [{$review['rating']}/5 ⭐] {$review['customer']}: \"{$review['text']}\"\n";
        }

        $prompt = "Kamu adalah analis customer experience restoran. Rangkum review pelanggan berikut dalam Bahasa Indonesia:

REVIEW PELANGGAN:
{$reviewText}

Berikan ringkasan dengan format:
📋 **RINGKASAN REVIEW**
- Persentase sentimen positif vs negatif
- Hal yang paling sering dipuji
- Hal yang paling sering dikeluhkan

⭐ **RATING RATA-RATA**: (hitung dari data)

💡 **REKOMENDASI PERBAIKAN**
- 2-3 saran konkret untuk meningkatkan kepuasan pelanggan

Jawab ringkas dan actionable.";

        return $this->generate($prompt);
    }
    /**
     * Generate a chat response using context and history.
     */
    public function generateChat(array $messages, string $systemContext): string
    {
        if (empty($this->apiKey)) {
            return '⚠️ Gemini API Key belum dikonfigurasi. Silakan set GEMINI_API_KEY di file .env Anda.';
        }

        $contents = [];
        foreach ($messages as $msg) {
            $contents[] = [
                'role' => $msg['role'] === 'ai' ? 'model' : 'user',
                'parts' => [['text' => $msg['text']]]
            ];
        }

        try {
            $response = Http::timeout(30)->post($this->baseUrl . '?key=' . $this->apiKey, [
                'systemInstruction' => [
                    'parts' => [['text' => $systemContext]]
                ],
                'contents' => $contents,
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 1024,
                ],
            ]);

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text', 'Tidak ada respons dari AI.');
            }

            Log::error('Gemini API Chat Error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return '❌ Error dari Gemini API (HTTP ' . $response->status() . ').';
        } catch (\Exception $e) {
            Log::error('Gemini API Exception', ['message' => $e->getMessage()]);
            return '❌ Gagal terhubung ke Gemini API: ' . $e->getMessage();
        }
    }
}
