<?php

namespace App\Exports\Sheets;

use App\Models\TransactionItem;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransactionSheet implements FromQuery, WithTitle, WithHeadings, WithMapping, WithStyles
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function query()
    {
        // Ambil Item Transaksi beserta Relasi Produk dan Header Transaksi
        return TransactionItem::query()
            ->with(['transaction.user', 'product'])
            ->whereHas('transaction', function($q) {
                $q->whereBetween('created_at', [$this->startDate, $this->endDate]);
            })
            ->latest();
    }

    public function map($item): array
    {
        return [
            $item->created_at->format('d/m/Y H:i'), // Tanggal
            $item->transaction->invoice_number,     // No Invoice
            $item->transaction->user->name ?? '-',  // Kasir
            $item->product->code ?? '-',            // Kode Barang
            $item->product->name ?? 'Item Dihapus', // Nama Barang
            $item->product->category->name ?? '-',  // Kategori
            $item->quantity,                        // Jumlah Beli
            $item->price,                           // Harga Satuan
            $item->total_price,                     // Total Subtotal
            ucfirst($item->transaction->payment_method) // Metode Bayar
        ];
    }

    public function headings(): array
    {
        return [
            'Tanggal Waktu',
            'No Invoice',
            'Kasir',
            'Kode Produk',
            'Nama Produk',
            'Kategori',
            'Qty Terjual',
            'Harga Satuan',
            'Total',
            'Pembayaran'
        ];
    }

    public function title(): string
    {
        return 'Laporan Penjualan & Stok';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // Baris 1 Bold
        ];
    }
}