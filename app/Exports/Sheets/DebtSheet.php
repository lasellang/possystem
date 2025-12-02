<?php

namespace App\Exports\Sheets;

use App\Models\Debt;
use Maatwebsite\Excel\Concerns\FromCollection; // Pakai Collection krn data sedikit
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DebtSheet implements FromCollection, WithTitle, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        // Ambil semua hutang yg belum lunas atau baru lunas
        return Debt::latest()->get();
    }

    public function map($debt): array
    {
        return [
            $debt->created_at->format('d/m/Y'),
            $debt->type == 'payable' ? 'Hutang Saya' : 'Piutang Orang',
            $debt->name,
            $debt->description,
            $debt->due_date ? $debt->due_date->format('d/m/Y') : '-',
            $debt->amount,
            $debt->remaining_amount,
            ucfirst($debt->status)
        ];
    }

    public function headings(): array
    {
        return [
            'Tgl Pencatatan',
            'Tipe',
            'Nama Pihak',
            'Keterangan',
            'Jatuh Tempo',
            'Total Awal',
            'Sisa Tagihan',
            'Status'
        ];
    }

    public function title(): string
    {
        return 'Data Hutang Piutang';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}