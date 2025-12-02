<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;
use App\Models\Account;
use App\Models\Finance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    // Halaman History Transaksi
    public function index()
    {
        $transactions = Transaction::with('user')->latest()->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    // Halaman Detail Transaksi
    public function show(Transaction $transaction)
    {
        $transaction->load('items.product', 'user');
        return view('transactions.show', compact('transaction'));
    }

    // Halaman Utama Kasir (POS)
    public function pos()
    {
        $products = Product::where('stock', '>', 0)->with('category')->get();
        $categories = Category::all();
        return view('pos.index', compact('products', 'categories'));
    }

    // Proses Simpan Transaksi (Checkout)
    public function store(Request $request)
    {
        $request->validate([
            'cart' => 'required|array',
            'cart.*.id' => 'required|exists:products,id',
            'cart.*.qty' => 'required|integer|min:1',
            'cash_amount' => 'required|numeric',
            'payment_method' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            // 1. Hitung Total Backend (Validasi Harga)
            $subtotal = 0;
            foreach ($request->cart as $item) {
                $product = Product::find($item['id']);
                // Cek Stok
                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stok {$product->name} tidak cukup!");
                }
                $subtotal += $product->sell_price * $item['qty'];
            }

            $tax = $subtotal * 0.11; // PPN 11%
            $total = $subtotal + $tax;
            $change = $request->cash_amount - $total;

            if ($change < 0) {
                throw new \Exception("Uang pembayaran kurang!");
            }

            // 2. Buat Header Transaksi
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'invoice_number' => 'INV-' . time(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'cash_amount' => $request->cash_amount,
                'change_amount' => $change,
                'payment_method' => $request->payment_method,
                'status' => 'paid'
            ]);

            // 3. Buat Detail Item & Kurangi Stok
            foreach ($request->cart as $item) {
                $product = Product::find($item['id']);
                
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['qty'],
                    'price' => $product->sell_price,
                    'total_price' => $product->sell_price * $item['qty']
                ]);

                // Kurangi Stok Master
                $product->decrement('stock', $item['qty']);

                // Catat History Stok (Movement)
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => 'out',
                    'quantity' => $item['qty'],
                    'current_stock' => $product->stock,
                    'reference' => $transaction->invoice_number,
                    'note' => 'Penjualan POS'
                ]);
            }

            // 4. Catat Keuangan (Pemasukan)
            // Mapping Akun berdasarkan metode bayar (Sederhana)
            $accountName = ($request->payment_method == 'cash') ? 'Kas Tunai' : 'Bank BCA';
            $account = Account::where('name', 'LIKE', "%$accountName%")->first();
            
            if ($account) {
                Finance::create([
                    'account_id' => $account->id,
                    'type' => 'income',
                    'category' => 'Penjualan',
                    'amount' => $total,
                    'transaction_date' => now(),
                    'reference_id' => $transaction->invoice_number,
                    'description' => 'Penjualan POS #' . $transaction->invoice_number
                ]);

                // Update Saldo Rekening
                $account->increment('balance', $total);
            }

            DB::commit();

            return response()->json([
                'status' => 'success', 
                'message' => 'Transaksi berhasil!', 
                'transaction_id' => $transaction->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    // Cetak Struk PDF
    public function print(Transaction $transaction)
    {
        $transaction->load('items.product', 'user');
        $pdf = Pdf::loadView('transactions.receipt', compact('transaction'));
        // Setup ukuran kertas struk (80mm x auto)
        $pdf->setPaper([0, 0, 226.77, 600], 'portrait'); 
        return $pdf->stream('struk-'.$transaction->invoice_number.'.pdf');
    }
}