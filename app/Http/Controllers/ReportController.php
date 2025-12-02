<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Finance;
use App\Models\TransactionItem; // Tambahkan ini
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\ActivityExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB; // WAJIB: Tambahkan ini untuk query Agregat

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // 1. Laporan Penjualan (List Transaksi)
        $transactions = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();
        
        $totalSales = $transactions->sum('total');
        $totalTransactions = $transactions->count();

        // 2. Laporan Keuangan
        $income = Finance::where('type', 'income')
            ->whereBetween('transaction_date', [$startDate, $endDate])->sum('amount');
        $expense = Finance::where('type', 'expense')
            ->whereBetween('transaction_date', [$startDate, $endDate])->sum('amount');
        $netProfit = $income - $expense;

        // --- FITUR BARU: PRODUK TERLARIS ---
        $topProducts = TransactionItem::select(
                'product_id',
                DB::raw('sum(quantity) as total_qty'),
                DB::raw('sum(total_price) as total_revenue')
            )
            ->whereHas('transaction', function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5) // Ambil 5 teratas
            ->get();

        // --- FITUR BARU: KATEGORI TERLARIS ---
        // Kita join manual agar lebih efisien mengambil nama kategori
        $topCategories = DB::table('transaction_items')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereBetween('transactions.created_at', [$startDate, $endDate])
            ->select('categories.name', DB::raw('sum(transaction_items.quantity) as total_qty'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return view('reports.index', compact(
            'startDate', 'endDate', 
            'transactions', 'totalSales', 'totalTransactions',
            'income', 'expense', 'netProfit',
            'topProducts', 'topCategories' // Kirim data baru ke view
        ));
    }

    // ... method export tetap sama ...
    public function export(Request $request)
    {
        // ... kode export Anda ...
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();
        $filename = 'Laporan_Aktivitas_' . $startDate->format('Ymd') . '_' . $endDate->format('Ymd') . '.xlsx';
        return Excel::download(new ActivityExport($startDate, $endDate), $filename);
    }
}