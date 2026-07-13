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

class RealInvestmentDepositWithdrawReportExport implements WithMultipleSheets
{
    public function __construct(
        private readonly array $report
    ) {}

    public function sheets(): array
    {
        return [
            new RealInvestmentDepositWithdrawAllUsersSheet($this->report),
            new RealInvestmentDepositWithdrawUserSheet('With Investment', $this->report['with_deposit_users']),
            new RealInvestmentDepositWithdrawUserSheet('Withdrawn More', $this->report['withdrawn_more_than_deposit']),
            new RealInvestmentDepositWithdrawUserSheet('Not Fully Withdrawn', $this->report['not_fully_withdrawn']),
            new RealInvestmentDepositWithdrawSummarySheet($this->report),
        ];
    }
}

trait BuildsDepositWithdrawRows
{
    protected function depositWithdrawHeaders(): array
    {
        return [
            'Sr #',
            'User ID',
            'Username',
            'Name',
            'Email',
            'Total Real Investment (Deposit)',
            'Total Withdrawal (All Earnings)',
            'Withdrawal - Deposit',
            'Amount Remaining',
            'Withdrawn More Than Deposit',
            'Deposit Fully Withdrawn?',
            'Withdraw - Profit Balance',
            'Withdraw - Level Income',
            'Withdraw - Spread Income',
            'Withdraw - Task Earning',
            'Withdraw - Rank Reward',
            'Withdraw - Other',
        ];
    }

    protected function buildDepositWithdrawUserRows(Collection $users): Collection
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
                round($user->total_real_investment, 2),
                round($user->total_withdrawal, 2),
                round($user->withdrawal_minus_deposit, 2),
                round($user->amount_remaining, 2),
                round($user->withdrawn_more_than_deposit, 2),
                $user->deposit_fully_withdrawn,
                round($user->withdraw_profit_balance, 2),
                round($user->withdraw_level_income, 2),
                round($user->withdraw_spread_income, 2),
                round($user->withdraw_task_earning, 2),
                round($user->withdraw_rank_reward, 2),
                round($user->withdraw_other, 2),
            ]);
        }

        return $rows;
    }

    protected function buildDepositWithdrawTotalRow(Collection $users): array
    {
        return [
            'TOTAL',
            '',
            '',
            '',
            '',
            round((float) $users->sum('total_real_investment'), 2),
            round((float) $users->sum('total_withdrawal'), 2),
            '',
            round((float) $users->sum('amount_remaining'), 2),
            round((float) $users->sum('withdrawn_more_than_deposit'), 2),
            $users->where('deposit_fully_withdrawn', 'Yes')->count() . ' fully withdrawn',
            round((float) $users->sum('withdraw_profit_balance'), 2),
            round((float) $users->sum('withdraw_level_income'), 2),
            round((float) $users->sum('withdraw_spread_income'), 2),
            round((float) $users->sum('withdraw_task_earning'), 2),
            round((float) $users->sum('withdraw_rank_reward'), 2),
            round((float) $users->sum('withdraw_other'), 2),
        ];
    }
}

class RealInvestmentDepositWithdrawAllUsersSheet implements FromCollection, ShouldAutoSize, WithTitle, WithEvents
{
    use BuildsDepositWithdrawRows;

    public function __construct(
        private readonly array $report
    ) {}

    public function title(): string
    {
        return 'All Users';
    }

    public function collection(): Collection
    {
        $s = $this->report['summary'];
        $users = $this->report['users'];

        $rows = collect([
            ['Real Investment Deposit vs Total Withdrawal Report'],
            ['Generated At', $this->report['generated_at']],
            ['Note', 'Deposit = approved REAL investment only (not card deposit). Withdrawal = all earning types.'],
            ['Total Users', $s['total_users']],
            ['Users With Real Investment', $s['users_with_real_investment']],
            ['Users Fully Withdrawn Deposit', $s['users_fully_withdrawn_deposit']],
            ['Users Withdrawn More Than Deposit', $s['users_withdrawn_more_than_deposit']],
            ['Total Real Investment', round($s['total_real_investment'], 2)],
            ['Total Withdrawal', round($s['total_withdrawal'], 2)],
            $this->depositWithdrawHeaders(),
        ]);

        $rows = $rows->concat($this->buildDepositWithdrawUserRows($users));

        if ($users->isNotEmpty()) {
            $rows->push($this->buildDepositWithdrawTotalRow($users));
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

                $sheet->mergeCells('A1:Q1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle('A4:A9')->getFont()->setBold(true);
                $sheet->getStyle('A4:B9')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E2EFDA');

                $sheet->getStyle("A{$headerRow}:Q{$headerRow}")->getFont()->setBold(true);
                $sheet->getStyle("A{$headerRow}:Q{$headerRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('D9E1F2');

                if ($userCount > 0) {
                    $sheet->getStyle("A{$totalRow}:Q{$totalRow}")->getFont()->setBold(true);
                    $sheet->getStyle("A{$totalRow}:Q{$totalRow}")->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('FCE4D6');
                }

                $sheet->freezePane('A11');
            },
        ];
    }
}

class RealInvestmentDepositWithdrawUserSheet implements FromCollection, ShouldAutoSize, WithTitle, WithEvents
{
    use BuildsDepositWithdrawRows;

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
        $rows = collect([$this->depositWithdrawHeaders()]);
        $rows = $rows->concat($this->buildDepositWithdrawUserRows($this->users));

        if ($this->users->isNotEmpty()) {
            $rows->push($this->buildDepositWithdrawTotalRow($this->users));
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

                $sheet->getStyle('A1:Q1')->getFont()->setBold(true);
                $sheet->getStyle('A1:Q1')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('D9E1F2');

                if ($userCount > 0) {
                    $sheet->getStyle("A{$totalRow}:Q{$totalRow}")->getFont()->setBold(true);
                    $sheet->getStyle("A{$totalRow}:Q{$totalRow}")->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('FCE4D6');
                }
            },
        ];
    }
}

class RealInvestmentDepositWithdrawSummarySheet implements FromCollection, ShouldAutoSize, WithTitle, WithEvents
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
            ['Deposit vs Withdrawal Summary'],
            ['Generated At', $this->report['generated_at']],
            [],
            ['Metric', 'Value'],
            ['Total Users', $s['total_users']],
            ['Users With Real Investment', $s['users_with_real_investment']],
            ['Deposit Fully Withdrawn', $s['users_fully_withdrawn_deposit']],
            ['Withdrawn More Than Deposit', $s['users_withdrawn_more_than_deposit']],
            [],
            ['Total Real Investment (Deposit)', round($s['total_real_investment'], 2)],
            ['Total Withdrawal (All Earnings)', round($s['total_withdrawal'], 2)],
            ['Total Amount Remaining', round($s['total_amount_remaining'], 2)],
            ['Total Withdrawn Extra (over deposit)', round($s['total_withdrawn_extra'], 2)],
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
