@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="page-header">
    <h1 class="page-title">Detail Transaksi</h1>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('transactions.index') }}" class="btn btn-outline">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('transactions.print', $transaction->id) }}" target="_blank" class="btn btn-primary">
            <i class="fa-solid fa-print"></i> Cetak Struk
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    <!-- Kiri: Item -->
    <div class="card">
        <div class="card-header">
            <div>
                <strong>{{ $transaction->invoice_number }}</strong><br>
                <small>{{ $transaction->created_at->format('d M Y, H:i') }}</small>
            </div>
            <span class="badge badge-success">{{ strtoupper($transaction->status) }}</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th style="text-align: center;">Qty</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->items as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'Item Dihapus' }}</td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: right;">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Kanan: Ringkasan -->
    <div class="card">
        <h3 class="card-title">Ringkasan</h3>
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span>Subtotal</span>
            <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span>Pajak (11%)</span>
            <span>Rp {{ number_format($transaction->tax, 0, ',', '.') }}</span>
        </div>
        <div style="border-top: 1px dashed #ccc; margin: 10px 0;"></div>
        <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 18px;">
            <span>TOTAL</span>
            <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
        </div>
        <div style="margin-top: 20px;">
            <small>Metode Bayar: {{ ucfirst($transaction->payment_method) }}</small><br>
            <small>Kasir: {{ $transaction->user->name ?? '-' }}</small>
        </div>
    </div>
</div>
@endsection