@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="page-header">
    <h1 class="page-title">Riwayat Transaksi</h1>
    <a href="{{ route('pos.index') }}" class="btn btn-primary">
        <i class="fa-solid fa-cash-register"></i> Transaksi Baru
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Penjualan Terbaru</h3>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Waktu</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td style="font-weight: 600;">{{ $trx->invoice_number }}</td>
                    <td>
                        <div>{{ $trx->created_at->format('d M Y') }}</div>
                        <div style="font-size: 12px; color: var(--gray);">{{ $trx->created_at->format('H:i') }} WIB</div>
                    </td>
                    <td>{{ $trx->user->name ?? 'Unknown' }}</td>
                    <td style="font-weight: 700;">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                    <td>
                        @if($trx->status == 'paid')
                            <span class="badge badge-success">Lunas</span>
                        @else
                            <span class="badge badge-danger">{{ ucfirst($trx->status) }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-sm btn-outline text-info" title="Lihat Detail">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="{{ route('transactions.print', $trx->id) }}" target="_blank" class="btn btn-sm btn-outline text-secondary" title="Cetak Struk">
                            <i class="fa-solid fa-print"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px; color: var(--gray);">
                        Belum ada transaksi.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="padding: 20px;">
        {{ $transactions->links() }}
    </div>
</div>
@endsection