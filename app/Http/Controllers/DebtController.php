<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\DebtPayment;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebtController extends Controller
{
    public function index()
    {
        $debts = Debt::latest()->paginate(10);
        $accounts = Account::all();
        
        // Hitung Ringkasan
        $payable = Debt::where('type', 'payable')->sum('remaining_amount'); // Hutang Kita
        $receivable = Debt::where('type', 'receivable')->sum('remaining_amount'); // Piutang Orang

        return view('debts.index', compact('debts', 'accounts', 'payable', 'receivable'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:payable,receivable',
            'name' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'due_date' => 'nullable|date',
            'description' => 'nullable|string'
        ]);

        Debt::create([
            'type' => $request->type,
            'name' => $request->name,
            'amount' => $request->amount,
            'remaining_amount' => $request->amount,
            'due_date' => $request->due_date,
            'description' => $request->description,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Data hutang/piutang berhasil dicatat!');
    }

    // Pembayaran Cicilan Hutang
    public function payment(Request $request, Debt $debt)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:' . $debt->remaining_amount,
            'account_id' => 'required|exists:accounts,id',
            'payment_date' => 'required|date'
        ]);

        try {
            DB::beginTransaction();

            // 1. Catat Pembayaran
            DebtPayment::create([
                'debt_id' => $debt->id,
                'account_id' => $request->account_id,
                'amount' => $request->amount,
                'payment_date' => $request->payment_date,
                'note' => $request->note
            ]);

            // 2. Kurangi Hutang
            $debt->decrement('remaining_amount', $request->amount);

            // 3. Update Status
            if ($debt->remaining_amount <= 0) {
                $debt->update(['status' => 'paid']);
            } else {
                $debt->update(['status' => 'partial']);
            }

            // 4. Update Saldo Rekening
            $account = Account::find($request->account_id);
            if ($debt->type == 'payable') {
                // Bayar Hutang -> Uang Keluar
                if ($account->balance < $request->amount) throw new \Exception("Saldo tidak cukup!");
                $account->decrement('balance', $request->amount);
            } else {
                // Terima Piutang -> Uang Masuk
                $account->increment('balance', $request->amount);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Pembayaran berhasil dicatat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}