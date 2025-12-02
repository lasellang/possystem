<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran</title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 12px; margin: 0; padding: 0; }
        .header { text-align: center; margin-bottom: 20px; }
        .title { font-weight: bold; font-size: 16px; }
        .info { margin-bottom: 10px; border-bottom: 1px dashed #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        td { padding: 5px 0; }
        .text-right { text-align: right; }
        .footer { text-align: center; margin-top: 20px; font-size: 10px; border-top: 1px dashed #000; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">POS SYSTEM</div>
        <div>Jl. Teknologi Modern No. 123</div>
        <div>Telp: 0812-3456-7890</div>
    </div>

    <div class="info">
        <div>No: {{ $transaction->invoice_number }}</div>
        <div>Tgl: {{ $transaction->created_at->format('d/m/Y H:i') }}</div>
        <div>Kasir: {{ $transaction->user->name }}</div>
    </div>

    <table>
        @foreach($transaction->items as $item)
        <tr>
            <td colspan="3">{{ $item->product->name }}</td>
        </tr>
        <tr>
            <td>{{ $item->quantity }} x {{ number_format($item->price,0,',','.') }}</td>
            <td class="text-right">{{ number_format($item->total_price,0,',','.') }}</td>
        </tr>
        @endforeach
    </table>

    <div style="border-top: 1px dashed #000; padding-top: 5px;">
        <table style="width: 100%">
            <tr>
                <td>Subtotal</td>
                <td class="text-right">{{ number_format($transaction->subtotal,0,',','.') }}</td>
            </tr>
            <tr>
                <td>PPN (11%)</td>
                <td class="text-right">{{ number_format($transaction->tax,0,',','.') }}</td>
            </tr>
            <tr style="font-weight: bold;">
                <td>TOTAL</td>
                <td class="text-right">{{ number_format($transaction->total,0,',','.') }}</td>
            </tr>
            <tr>
                <td>Bayar ({{ ucfirst($transaction->payment_method) }})</td>
                <td class="text-right">{{ number_format($transaction->cash_amount,0,',','.') }}</td>
            </tr>
            <tr>
                <td>Kembali</td>
                <td class="text-right">{{ number_format($transaction->change_amount,0,',','.') }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Terima Kasih atas Kunjungan Anda<br>
        Barang yang sudah dibeli tidak dapat ditukar
    </div>
</body>
</html>