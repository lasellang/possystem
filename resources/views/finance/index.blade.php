@extends('layouts.app')

@section('title', 'Keuangan & Arus Kas')

@section('content')
<div class="page-header">
    <h1 class="page-title">Keuangan</h1>
    <div style="display: flex; gap: 10px;">
        <button onclick="openModal('incomeModal')" class="btn btn-success">
            <i class="fa-solid fa-arrow-down"></i> Catat Pemasukan
        </button>
        <button onclick="openModal('expenseModal')" class="btn btn-danger">
            <i class="fa-solid fa-arrow-up"></i> Catat Pengeluaran
        </button>
    </div>
</div>

<!-- Account Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 32px;">
    @foreach($accounts as $acc)
    <div class="card" style="margin-bottom: 0;">
        <div style="color: var(--gray); font-size: 13px; margin-bottom: 5px;">{{ $acc->name }} ({{ ucfirst($acc->type) }})</div>
        <div style="font-size: 24px; font-weight: 700;">Rp {{ number_format($acc->balance, 0, ',', '.') }}</div>
        <div style="font-size: 12px; color: var(--primary); margin-top: 5px;">{{ $acc->account_number }}</div>
    </div>
    @endforeach
</div>

<!-- History Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Riwayat Transaksi Keuangan</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Tipe</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Rekening</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($finances as $item)
                <tr>
                    <td>{{ $item->transaction_date->format('d M Y') }}</td>
                    <td>
                        @if($item->type == 'income')
                            <span class="badge badge-success">Masuk</span>
                        @else
                            <span class="badge badge-danger">Keluar</span>
                        @endif
                    </td>
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->description ?? '-' }}</td>
                    <td>{{ $item->account->name }}</td>
                    <td style="font-weight: 600; color: {{ $item->type == 'income' ? 'var(--success)' : 'var(--danger)' }}">
                        {{ $item->type == 'income' ? '+' : '-' }} Rp {{ number_format($item->amount, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding: 20px;">
        {{ $finances->links() }}
    </div>
</div>

<!-- Modal Template for Form -->
<div id="expenseModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Catat Pengeluaran</h3>
            <button onclick="closeModal('expenseModal')" class="close-btn">&times;</button>
        </div>
        <form action="{{ route('finance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="type" value="expense">
            <div class="form-group">
                <label class="form-label">Tanggal</label>
                <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="category" class="form-control">
                    <option value="Operasional">Operasional (Listrik/Air)</option>
                    <option value="Gaji">Gaji Karyawan</option>
                    <option value="Belanja Stok">Belanja Stok</option>
                    <option value="Marketing">Marketing / Iklan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Sumber Dana</label>
                <select name="account_id" class="form-control">
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}">{{ $acc->name }} (Rp {{ number_format($acc->balance,0,',','.') }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Jumlah (Rp)</label>
                <input type="number" name="amount" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="description" class="form-control" rows="2"></textarea>
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button type="submit" class="btn btn-danger">Simpan Pengeluaran</button>
            </div>
        </form>
    </div>
</div>

<div id="incomeModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Catat Pemasukan Lain</h3>
            <button onclick="closeModal('incomeModal')" class="close-btn">&times;</button>
        </div>
        <form action="{{ route('finance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="type" value="income">
            <div class="form-group">
                <label class="form-label">Tanggal</label>
                <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="category" class="form-control">
                    <option value="Suntikan Modal">Suntikan Modal</option>
                    <option value="Bonus">Bonus / Hibah</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Masuk ke Rekening</label>
                <select name="account_id" class="form-control">
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Jumlah (Rp)</label>
                <input type="number" name="amount" class="form-control" required>
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button type="submit" class="btn btn-success">Simpan Pemasukan</button>
            </div>
        </form>
    </div>
</div>

<style>
    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; display: flex; align-items: center; justify-content: center; }
    .modal-content { background: white; padding: 24px; border-radius: 16px; width: 100%; max-width: 450px; animation: slideDown 0.3s ease; }
    .close-btn { background: none; border: none; font-size: 24px; cursor: pointer; color: var(--gray); }
    @keyframes slideDown { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>

<script>
    function openModal(id) { document.getElementById(id).style.display = 'flex'; }
    function closeModal(id) { document.getElementById(id).style.display = 'none'; }
</script>
@endsection