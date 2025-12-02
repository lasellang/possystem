<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use App\Models\Finance;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalysisController extends Controller
{
    public function index()
    {
        return view('analysis.index');
    }

    // 1. GENERATE ANALISIS AWAL (Laporan Lengkap)
    public function generate(Request $request)
    {
        try {
            $contextData = $this->getBusinessContext();
            
            $prompt = "
                Bertindaklah sebagai Konsultan Bisnis Profesional. Analisis data toko saya berikut (30 hari terakhir):
                $contextData
                
                TUGAS:
                Berikan analisis tajam dalam format Markdown.
                1. Kesehatan Bisnis (Omset & Transaksi).
                2. Strategi Stok (Produk Laris vs Stok Menipis).
                3. Efisiensi Keuangan.
                4. 3 Action Plan konkret untuk besok.
            ";

            $aiResponse = $this->callGemini($prompt);
            return response()->json(['status' => 'success', 'analysis' => Str::markdown($aiResponse)]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // 2. CHAT LANJUTAN (Tanya Jawab)
    public function chat(Request $request)
    {
        try {
            $userMessage = $request->input('message');
            $contextData = $this->getBusinessContext();

            // Kita kirim ulang konteks data agar AI tidak lupa kondisi toko
            $prompt = "
                KONTEKS DATA TOKO SAAT INI:
                $contextData

                PERTANYAAN USER:
                $userMessage

                INSTRUKSI:
                Jawab pertanyaan user berdasarkan data toko di atas. Berikan jawaban yang praktis, singkat, dan langsung pada intinya.
            ";

            $aiResponse = $this->callGemini($prompt);
            return response()->json(['status' => 'success', 'reply' => Str::markdown($aiResponse)]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // --- HELPER FUNCTIONS ---

    private function getBusinessContext()
    {
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();

        $totalSales = Transaction::whereBetween('created_at', [$startDate, $endDate])->sum('total');
        $trxCount = Transaction::whereBetween('created_at', [$startDate, $endDate])->count();
        
        $topProducts = TransactionItem::select('product_id', DB::raw('sum(quantity) as total_qty'))
            ->with('product')
            ->whereHas('transaction', function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->groupBy('product_id')->orderByDesc('total_qty')->limit(5)->get()
            ->map(function($item) {
                return $item->product->name . ' (' . $item->total_qty . ' ' . $item->product->unit . ')';
            })->implode(', ');

        $lowStock = Product::whereColumn('stock', '<=', 'min_stock_alert')->get()
            ->map(function($p) { return $p->name . ' (Sisa: ' . $p->stock . ')'; })->implode(', ');

        $income = Finance::where('type', 'income')->whereBetween('transaction_date', [$startDate, $endDate])->sum('amount');
        $expense = Finance::where('type', 'expense')->whereBetween('transaction_date', [$startDate, $endDate])->sum('amount');

        return "
            - Total Omset: Rp " . number_format($totalSales, 0, ',', '.') . "
            - Jumlah Transaksi: $trxCount
            - Produk Terlaris: " . ($topProducts ?: '-') . "
            - Stok Kritis: " . ($lowStock ?: 'Aman') . "
            - Pemasukan Lain: Rp " . number_format($income, 0, ',', '.') . "
            - Pengeluaran Operasional: Rp " . number_format($expense, 0, ',', '.') . "
        ";
    }

    private function callGemini($prompt)
    {
        $apiKey = env('GEMINI_API_KEY');
        if(!$apiKey) throw new \Exception('API Key belum disetting.');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'x-goog-api-key' => $apiKey
        ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent", [
            'contents' => [['parts' => [['text' => $prompt]]]]
        ]);

        if ($response->failed()) {
            throw new \Exception('AI Error: ' . ($response->json()['error']['message'] ?? 'Unknown'));
        }

        return $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, tidak ada respon.';
    }
}