@extends('layouts.app')

@section('title', 'Manajemen Hutang Piutang')

@section('content')
<div class="page-header">
    <h1 class="page-title">Hutang & Piutang</h1>
    <button onclick="openModal('addDebtModal')" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Tambah Baru
    </button>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;">
    <div class="card" style="margin-bottom: 0; background: #fff1f2; border: 1px solid #fda4af;">
        <div style="color: #be123c; font-weight: 600;">Hutang (Harus Dibayar)</div>
        <div style="font-size: 28px; font-weight: 700; color: #881337;">Rp {{ number_format($payable, 0, ',', '.') }}</div>
    </div>
    <div class="card" style="margin-bottom: 0; background: #f0fdf4; border: 1px solid #86efac;">
        <div style="color: #15803d; font-weight: 600;">Piutang (Akan Diterima)</div>
        <div style="font-size: 28px; font-weight: 700; color: #14532d;">Rp {{ number_format($receivable, 0, ',', '.') }}</div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tipe</th>
                    <th>Nama Pihak</th>
                    <th>Jatuh Tempo</th>
                    <th>Total</th>
                    <th>Sisa Tagihan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($debts as $d)
                <tr>
                    <td>
                        @if($d->type == 'payable')
                            <span class="badge badge-danger">Hutang Kita</span>
                        @else
                            <span class="badge badge-success">Piutang</span>
                        @endif
                    </td>
                    <td style="font-weight: 600;">{{ $d->name }}</td>
                    <td>{{ $d->due_date ? $d->due_date->format('d M Y') : '-' }}</td>
                    <td>Rp {{ number_format($d->amount, 0, ',', '.') }}</td>
                    <td style="font-weight: 700;">Rp {{ number_format($d->remaining_amount, 0, ',', '.') }}</td>
                    <td>
                        @if($d->status == 'paid')
                            <span class="badge badge-success">Lunas</span>
                        @elseif($d->status == 'partial')
                            <span class="badge badge-warning">Dicicil</span>
                        @else
                            <span class="badge badge-danger">Belum Bayar</span>
                        @endif
                    </td>
                    <td>
                        @if($d->status != 'paid')
                            <button onclick="payDebt({{ $d }})" class="btn btn-sm btn-primary">
                                {{ $d->type == 'payable' ? 'Bayar' : 'Terima' }}
                            </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Hutang -->
<div id="addDebtModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Catat Hutang/Piutang</h3>
            <button onclick="closeModal('addDebtModal')" class="close-btn">&times;</button>
        </div>
        <form action="{{ route('debts.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Tipe</label>
                <select name="type" class="form-control">
                    <option value="payable">Hutang (Saya berhutang)</option>
                    <option value="receivable">Piutang (Orang berhutang)</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Pihak (Supplier/Customer)</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jumlah (Rp)</label>
                <input type="number" name="amount" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jatuh Tempo</label>
                <input type="date" name="due_date" class="form-control">
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Bayar -->
<div id="payModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Input Pembayaran</h3>
            <button onclick="closeModal('payModal')" class="close-btn">&times;</button>
        </div>
        <form id="payForm" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Jumlah Pembayaran</label>
                <input type="number" name="amount" id="payAmount" class="form-control" required>
                <small style="color: var(--gray);">Sisa tagihan: <span id="maxPay"></span></small>
            </div>
            <div class="form-group">
                <label class="form-label">Rekening</label>
                <select name="account_id" class="form-control">
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}">{{ $acc->name }} (Rp {{ number_format($acc->balance,0,',','.') }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal</label>
                <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}">
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button type="submit" class="btn btn-success">Proses</button>
            </div>
        </form>
    </div>
</div>

<style>
    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; display: flex; align-items: center; justify-content: center; }
    .modal-content { background: white; padding: 24px; border-radius: 16px; width: 100%; max-width: 450px; }
    .close-btn { background: none; border: none; font-size: 24px; cursor: pointer; color: var(--gray); }
</style>

<script>
    function openModal(id) { document.getElementById(id).style.display = 'flex'; }
    function closeModal(id) { document.getElementById(id).style.display = 'none'; }
    
    function payDebt(debt) {
        document.getElementById('payForm').action = '/debts/' + debt.id + '/pay';
        document.getElementById('payAmount').value = debt.remaining_amount;
        document.getElementById('maxPay').innerText = new Intl.NumberFormat('id-ID').format(debt.remaining_amount);
        openModal('payModal');
    }
</script>
@endsection