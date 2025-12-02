<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\Sheets\TransactionSheet;
use App\Exports\Sheets\FinanceSheet;
use App\Exports\Sheets\DebtSheet;

class ActivityExport implements WithMultipleSheets
{
    use Exportable;

    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function sheets(): array
    {
        $sheets = [];

        // Sheet 1: Penjualan Detail
        $sheets[] = new TransactionSheet($this->startDate, $this->endDate);

        // Sheet 2: Keuangan
        $sheets[] = new FinanceSheet($this->startDate, $this->endDate);

        // Sheet 3: Hutang
        $sheets[] = new DebtSheet();

        return $sheets;
    }
}