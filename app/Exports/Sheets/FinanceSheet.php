<?php

namespace App\Exports\Sheets;

use App\Models\Finance;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FinanceSheet implements FromQuery, WithTitle, WithHeadings, WithMapping, WithStyles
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
        return Finance::query()
            ->with('account')
            ->whereBetween('transaction_date', [$this->startDate, $this->endDate])
            ->orderBy('transaction_date');
    }

    public function map($finance): array
    {
        return [
            $finance->transaction_date->format('d/m/Y'),
            $finance->type == 'income' ? 'Pemasukan' : 'Pengeluaran',
            $finance->category,
            $finance->description,
            $finance->account->name,
            $finance->type == 'income' ? $finance->amount : 0, // Kolom Debet
            $finance->type == 'expense' ? $finance->amount : 0, // Kolom Kredit
        ];
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Tipe',
            'Kategori',
            'Keterangan',
            'Ke Rekening',
            'Masuk (Debet)',
            'Keluar (Kredit)'
        ];
    }

    public function title(): string
    {
        return 'Arus Kas (Keuangan)';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}