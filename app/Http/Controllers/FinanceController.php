<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    public function index()
    {
        // Data Rekening
        $accounts = Account::all();
        $totalCash = $accounts->where('type', 'cash')->sum('balance');
        $totalBank = $accounts->where('type', 'bank')->sum('balance');

        // History Keuangan (Terbaru)
        $finances = Finance::with('account')->latest()->paginate(10);

        // Chart Data (Cashflow 6 bulan terakhir)
        // Note: Implementasi simple untuk chart
        
        return view('finance.index', compact('accounts', 'finances', 'totalCash', 'totalBank'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:1',
            'category' => 'required|string',
            'account_id' => 'required|exists:accounts,id',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            // 1. Catat di tabel finances
            Finance::create([
                'account_id' => $request->account_id,
                'type' => $request->type,
                'category' => $request->category, // Misal: Listrik, Gaji, Bonus
                'amount' => $request->amount,
                'transaction_date' => $request->transaction_date,
                'description' => $request->description,
                'reference_id' => 'MAN-' . time()
            ]);

            // 2. Update Saldo Rekening
            $account = Account::find($request->account_id);
            if ($request->type == 'income') {
                $account->increment('balance', $request->amount);
            } else {
                if ($account->balance < $request->amount) {
                    throw new \Exception("Saldo rekening tidak cukup!");
                }
                $account->decrement('balance', $request->amount);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Data keuangan berhasil dicatat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}