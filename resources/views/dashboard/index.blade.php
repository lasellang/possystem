@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard Overview</h1>
            <p style="color: var(--gray);">Ringkasan aktivitas bisnis Anda hari ini.</p>
        </div>
        <a href="{{ route('pos.index') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Transaksi Baru
        </a>
    </div>

    <!-- Summary Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-bottom: 32px;">
        <!-- Card 1 -->
        <div class="card" style="margin-bottom: 0; display: flex; align-items: center; gap: 20px;">
            <div style="width: 50px; height: 50px; border-radius: 12px; background: #e0e7ff; color: #6366f1; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div>
                <div style="color: var(--gray); font-size: 13px; font-weight: 500;">Penjualan Hari Ini</div>
                <div style="font-size: 24px; font-weight: 700;">Rp {{ number_format($salesToday, 0, ',', '.') }}</div>
            </div>
        </div>
        
        <!-- Card 2 -->
        <div class="card" style="margin-bottom: 0; display: flex; align-items: center; gap: 20px;">
            <div style="width: 50px; height: 50px; border-radius: 12px; background: #f3e8ff; color: #8b5cf6; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div>
                <div style="color: var(--gray); font-size: 13px; font-weight: 500;">Penjualan Bulan Ini</div>
                <div style="font-size: 24px; font-weight: 700;">Rp {{ number_format($salesMonth, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="card" style="margin-bottom: 0; display: flex; align-items: center; gap: 20px;">
            <div style="width: 50px; height: 50px; border-radius: 12px; background: #dbeafe; color: #3b82f6; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <div>
                <div style="color: var(--gray); font-size: 13px; font-weight: 500;">Total Produk</div>
                <div style="font-size: 24px; font-weight: 700;">{{ $totalProducts }}</div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="card" style="margin-bottom: 0; display: flex; align-items: center; gap: 20px;">
            <div style="width: 50px; height: 50px; border-radius: 12px; background: #fee2e2; color: #ef4444; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <div style="color: var(--gray); font-size: 13px; font-weight: 500;">Stok Menipis</div>
                <div style="font-size: 24px; font-weight: 700;">{{ $lowStockCount }}</div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <!-- Chart Section -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Grafik Penjualan (7 Hari Terakhir)</h3>
            </div>
            <div style="height: 300px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Top Products -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Produk Terlaris</h3>
            </div>
            <ul style="list-style: none;">
                @forelse($topProducts as $item)
                    <li style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #f1f5f9;">
                        <div style="width: 40px; height: 40px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--gray);">
                            <i class="fa-solid fa-image"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; font-size: 14px;">{{ $item->product->name ?? 'Deleted Product' }}</div>
                            <div style="font-size: 12px; color: var(--gray);">Terjual: {{ $item->total_qty }} {{ $item->product->unit ?? '' }}</div>
                        </div>
                    </li>
                @empty
                    <li style="text-align: center; color: var(--gray);">Belum ada data penjualan.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Transaksi Terakhir</h3>
            <a href="{{ route('transactions.index') }}" style="font-size: 13px; color: var(--primary); font-weight: 500;">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Kasir</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransactions as $trx)
                    <tr>
                        <td style="font-weight: 500;">{{ $trx->invoice_number }}</td>
                        <td>{{ $trx->user->name ?? 'Unknown' }}</td>
                        <td>{{ $trx->created_at->format('d M Y H:i') }}</td>
                        <td style="font-weight: 600;">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-success">Lunas</span>
                        </td>
                        <td>
                            <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-sm btn-outline">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--gray);">Belum ada transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@stack('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        // Data dari Controller
        const labels = @json($dates);
        const data = @json($totals);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan',
                    data: data,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#6366f1',
                    pointBorderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [2, 4], color: '#f1f5f9' },
                        ticks: { font: { size: 11 } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    }
                }
            }
        });
    });
</script>