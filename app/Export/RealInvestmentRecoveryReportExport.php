<?php

namespace App\Export;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RealInvestmentRecoveryReportExport implements WithMultipleSheets
{
    public function __construct(
        private readonly array $report
    ) {}

    public function sheets(): array
    {
        return [
            new RealInvestmentRecoveryAllUsersSheet($this->report),
            new RealInvestmentRecoveryUserSheet('Profit ON Users', $this->report['profit_on_users']),
            new RealInvestmentRecoveryUserSheet('Profit OFF Users', $this->report['profit_off_users']),
            new RealInvestmentRecoveryUserSheet('Fully Recovered', $this->report['fully_recovered_users']),
            new RealInvestmentRecoveryUserSheet('Not Recovered Yet', $this->report['not_recovered_users']),
            new RealInvestmentRecoverySummarySheet($this->report),
        ];
    }
}

trait BuildsRecoveryUserRows
{
    protected function recoveryHeaders(): array
    {
        return [
            'Sr #',
            'User ID',
            'Username',
            'Name',
            'Email',
            'Profit Status',
            'Total Real Investment',
            'Total Profit Earned',
            'Recovery %',
            'Amount Remaining',
            'Recovery Status',
            'Investment Fully Recovered?',
        ];
    }

    protected function buildRecoveryUserRows(Collection $users): Collection
    {
        $rows = collect();
        $sr = 1;

        foreach ($users as $user) {
            $rows->push([
                $sr++,
                $user->user_id,
                $user->username,
                $user->name,
                $user->email,
                $user->profit_status,
                round($user->total_real_investment, 2),
                round($user->total_profit_earned, 2),
                round($user->recovery_percent, 2),
                round($user->amount_remaining, 2),
                $user->recovery_status,
                $user->investment_fully_recovered,
            ]);
        }

        return $rows;
    }

    protected function buildRecoveryTotalRow(Collection $users): array
    {
        return [
            'TOTAL',
            '',
            '',
            '',
            '',
            '',
            round((float) $users->sum('total_real_investment'), 2),
            round((float) $users->sum('total_profit_earned'), 2),
            '',
            round((float) $users->sum('amount_remaining'), 2),
            '',
            $users->where('investment_fully_recovered', 'Yes')->count() . ' recovered',
        ];
    }
}

class RealInvestmentRecoveryAllUsersSheet implements FromCollection, ShouldAutoSize, WithTitle, WithEvents
{
    use BuildsRecoveryUserRows;

    public function __construct(
        private readonly array $report
    ) {}

    public function title(): string
    {
        return 'All Users';
    }

    public function collection(): Collection
    {
        $summary = $this->report['summary'];
        $users = $this->report['users'];

        $rows = collect([
            ['Real Investment Recovery Report'],
            ['Generated At', $this->report['generated_at']],
            ['Note', 'Compares total real investment vs total profit earned (ROI credited).'],
            ['Total Users', $summary['total_users']],
            ['Fully Recovered Users', $summary['fully_recovered_users']],
            ['Not Recovered Users', $summary['not_recovered_users']],
            ['Total Real Investment', round($summary['total_real_investment'], 2)],
            ['Total Profit Earned', round($summary['total_profit_earned'], 2)],
            ['Total Amount Remaining', round($summary['total_amount_remaining'], 2)],
            $this->recoveryHeaders(),
        ]);

        $rows = $rows->concat($this->buildRecoveryUserRows($users));

        if ($users->isNotEmpty()) {
            $rows->push($this->buildRecoveryTotalRow($users));
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        $userCount = $this->report['users']->count();
        $headerRow = 10;
        $totalRow = $headerRow + $userCount + 1;

        return [
            AfterSheet::class => function (AfterSheet $event) use ($headerRow, $totalRow, $userCount): void {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:L1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle('A4:A9')->getFont()->setBold(true);
                $sheet->getStyle('A4:B9')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E2EFDA');

                $sheet->getStyle("A{$headerRow}:L{$headerRow}")->getFont()->setBold(true);
                $sheet->getStyle("A{$headerRow}:L{$headerRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('D9E1F2');

                if ($userCount > 0) {
                    $sheet->getStyle("A{$totalRow}:L{$totalRow}")->getFont()->setBold(true);
                    $sheet->getStyle("A{$totalRow}:L{$totalRow}")->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('FCE4D6');
                }

                $sheet->freezePane('A11');
            },
        ];
    }
}

class RealInvestmentRecoveryUserSheet implements FromCollection, ShouldAutoSize, WithTitle, WithEvents
{
    use BuildsRecoveryUserRows;

    public function __construct(
        private readonly string $sheetTitle,
        private readonly Collection $users
    ) {}

    public function title(): string
    {
        return mb_substr($this->sheetTitle, 0, 31);
    }

    public function collection(): Collection
    {
        $rows = collect([$this->recoveryHeaders()]);
        $rows = $rows->concat($this->buildRecoveryUserRows($this->users));

        if ($this->users->isNotEmpty()) {
            $rows->push($this->buildRecoveryTotalRow($this->users));
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        $userCount = $this->users->count();
        $totalRow = 1 + $userCount + 1;

        return [
            AfterSheet::class => function (AfterSheet $event) use ($totalRow, $userCount): void {
                $sheet = $event->sheet->getDelegate();

                $sheet->getStyle('A1:L1')->getFont()->setBold(true);
                $sheet->getStyle('A1:L1')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('D9E1F2');

                if ($userCount > 0) {
                    $sheet->getStyle("A{$totalRow}:L{$totalRow}")->getFont()->setBold(true);
                    $sheet->getStyle("A{$totalRow}:L{$totalRow}")->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('FCE4D6');
                }
            },
        ];
    }
}

class RealInvestmentRecoverySummarySheet implements FromCollection, ShouldAutoSize, WithTitle, WithEvents
{
    public function __construct(
        private readonly array $report
    ) {}

    public function title(): string
    {
        return 'Summary';
    }

    public function collection(): Collection
    {
        $s = $this->report['summary'];

        return collect([
            ['Real Investment Recovery Summary'],
            ['Generated At', $this->report['generated_at']],
            [],
            ['Metric', 'Count / Amount'],
            ['Total Real Investment Users', $s['total_users']],
            ['Profit ON Users', $s['profit_on_users']],
            ['Profit OFF Users', $s['profit_off_users']],
            ['Fully Recovered (profit >= investment)', $s['fully_recovered_users']],
            ['Not Fully Recovered Yet', $s['not_recovered_users']],
            [],
            ['Total Real Investment', round($s['total_real_investment'], 2)],
            ['Total Profit Earned', round($s['total_profit_earned'], 2)],
            ['Total Amount Remaining to Recover', round($s['total_amount_remaining'], 2)],
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:B1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

                $sheet->getStyle('A4:B4')->getFont()->setBold(true);
                $sheet->getStyle('A4:B4')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('D9E1F2');
            },
        ];
    }
}
