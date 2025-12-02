@extends('layouts.app')

@section('title', 'Laporan Bisnis')

@section('content')
<div class="page-header">
    <h1 class="page-title">Laporan Bisnis</h1>
</div>

<!-- Filter Tanggal -->
<div class="card" style="padding: 20px;">
<form action="{{ route('reports.index') }}" method="GET" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate->format('Y-m-d') }}">
        </div>
        <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate->format('Y-m-d') }}">
        </div>
        
        <!-- Tombol Filter -->
        <button type="submit" class="btn btn-primary" style="height: 42px;">
            <i class="fa-solid fa-filter"></i> Filter
        </button>

        <!-- Tombol Export Excel (Baru) -->
        <a href="{{ route('reports.export', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" class="btn btn-success" style="height: 42px; display: flex; align-items: center; background: #10b981; border: none;">
            <i class="fa-solid fa-file-excel" style="margin-right: 8px;"></i> Export Excel
        </a>
    </form>
</div>

<!-- Ringkasan -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-bottom: 32px;">
    <div class="card" style="margin: 0; text-align: center;">
        <div style="color: var(--gray); font-size: 13px;">Total Omset</div>
        <div style="font-size: 20px; font-weight: 700; color: var(--primary);">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
    </div>
    <div class="card" style="margin: 0; text-align: center;">
        <div style="color: var(--gray); font-size: 13px;">Pemasukan (Cashflow)</div>
        <div style="font-size: 20px; font-weight: 700; color: var(--success);">Rp {{ number_format($income, 0, ',', '.') }}</div>
    </div>
    <div class="card" style="margin: 0; text-align: center;">
        <div style="color: var(--gray); font-size: 13px;">Pengeluaran</div>
        <div style="font-size: 20px; font-weight: 700; color: var(--danger);">Rp {{ number_format($expense, 0, ',', '.') }}</div>
    </div>
    <div class="card" style="margin: 0; text-align: center;">
        <div style="color: var(--gray); font-size: 13px;">Laba Bersih</div>
        <div style="font-size: 20px; font-weight: 700; color: {{ $netProfit >= 0 ? 'var(--success)' : 'var(--danger)' }};">
            Rp {{ number_format($netProfit, 0, ',', '.') }}
        </div>
    </div>
</div>

<!-- AREA BARU: Statistik Produk & Kategori -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 32px;">
    
    <!-- 1. Produk Terlaris -->
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <h3 class="card-title"><i class="fa-solid fa-trophy" style="color: #eab308;"></i> 5 Produk Terlaris</h3>
        </div>
        <div class="table-responsive">
            <table style="font-size: 13px;">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th>Produk</th>
                        <th style="text-align: center;">Terjual</th>
                        <th style="text-align: right;">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topProducts as $index => $item)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span style="background: #e0e7ff; color: var(--primary); width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 10px;">
                                    {{ $index + 1 }}
                                </span>
                                <span style="font-weight: 600;">{{ $item->product->name ?? 'Item Dihapus' }}</span>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-success">{{ $item->total_qty }} {{ $item->product->unit ?? '' }}</span>
                        </td>
                        <td style="text-align: right; color: var(--gray);">
                            Rp {{ number_format($item->total_revenue, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--gray); padding: 20px;">Belum ada data penjualan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Kategori Favorit -->
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <h3 class="card-title"><i class="fa-solid fa-chart-pie" style="color: var(--secondary);"></i> Top Kategori</h3>
        </div>
        <ul style="list-style: none; padding: 0;">
            @php
                // Hitung total qty semua kategori untuk persentase bar
                $grandTotalQty = $topCategories->sum('total_qty'); 
            @endphp

            @forelse($topCategories as $cat)
                @php
                    $percent = $grandTotalQty > 0 ? ($cat->total_qty / $grandTotalQty) * 100 : 0;
                @endphp
                <li style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 13px; font-weight: 500;">
                        <span>{{ $cat->name }}</span>
                        <span style="color: var(--gray);">{{ $cat->total_qty }} item</span>
                    </div>
                    <div style="width: 100%; height: 8px; background: #f1f5f9; border-radius: 10px; overflow: hidden;">
                        <div style="width: {{ $percent }}%; height: 100%; background: linear-gradient(90deg, var(--primary), var(--secondary)); border-radius: 10px;"></div>
                    </div>
                </li>
            @empty
                <li style="text-align: center; color: var(--gray); padding: 20px;">Belum ada data.</li>
            @endforelse
        </ul>
    </div>

</div>
<!-- Akhir AREA BARU -->



<!-- Tabel Penjualan -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Penjualan Periode Ini</h3>
        <button onclick="window.print()" class="btn btn-sm btn-outline">
            <i class="fa-solid fa-print"></i> Cetak Laporan
        </button>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $t)
                <tr>
                    <td>{{ $t->invoice_number }}</td>
                    <td>{{ $t->created_at->format('d M Y H:i') }}</td>
                    <td>{{ ucfirst($t->payment_method) }}</td>
                    <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: var(--gray);">Tidak ada data penjualan pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection