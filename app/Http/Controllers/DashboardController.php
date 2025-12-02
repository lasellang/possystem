<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Summary Cards Data
        $today = Carbon::today();
        
        $salesToday = Transaction::whereDate('created_at', $today)->sum('total');
        $salesMonth = Transaction::whereMonth('created_at', Carbon::now()->month)->sum('total');
        $totalProducts = Product::count();
        $lowStockCount = Product::whereColumn('stock', '<=', 'min_stock_alert')->count();

        // 2. Chart Data (Sales last 7 days)
        $dates = collect();
        $totals = collect();
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dates->push($date->format('d M'));
            
            $sum = Transaction::whereDate('created_at', $date)->sum('total');
            $totals->push($sum);
        }

        // 3. Recent Transactions
        $recentTransactions = Transaction::with('user')->latest()->take(5)->get();

        // 4. Top Selling Products
        $topProducts = TransactionItem::select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'salesToday', 'salesMonth', 'totalProducts', 'lowStockCount',
            'dates', 'totals', 'recentTransactions', 'topProducts'
        ));
    }
}