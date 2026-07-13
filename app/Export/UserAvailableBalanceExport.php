<?php

namespace App\Export;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UserAvailableBalanceExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function __construct(
        private readonly Collection $rows
    ) {}

    public function collection(): Collection
    {
        return $this->rows->map(fn ($row) => [
            $row->user_id,
            $row->user_name,
            $row->username,
            $row->email,
            (float) $row->task_earning,
            (float) $row->profit_balance,
            (float) $row->level_income,
            (float) $row->spread_income,
            (float) $row->rank_reward,
            (float) $row->rank_salary,
            (float) $row->total_available,
        ]);
    }

    public function headings(): array
    {
        return [
            'User ID',
            'Name',
            'Username',
            'Email',
            'Task Earning (Available)',
            'Profit Balance (Available)',
            'Level Income (Available)',
            'Spread Income (Available)',
            'Rank Reward (Available)',
            'Rank Salary',
            'Total Available',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $this->rows->count() + 1;

        return [
            1 => ['font' => ['bold' => true]],
            $lastRow => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E2EFDA'],
                ],
            ],
        ];
    }
}
