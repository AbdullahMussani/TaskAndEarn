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

class RealInvestmentProfitWithdrawReportExport implements WithMultipleSheets
{
    public function __construct(
        private readonly array $report
    ) {}

    public function sheets(): array
    {
        return [
            new RealInvestmentCategoryUserSheet(
                'OFF Users',
                'Profit OFF + Withdraw OFF',
                $this->report['both_off']
            ),
            new RealInvestmentCategoryUserSheet(
                'ON Users',
                'Profit ON + Withdraw ON',
                $this->report['both_on']
            ),
            new RealInvestmentCombinedUserSheet($this->report),
            new RealInvestmentCategoryInvestmentSheet(
                'Investments OFF',
                $this->report['both_off']
            ),
            new RealInvestmentCategoryInvestmentSheet(
                'Investments ON',
                $this->report['both_on']
            ),
            new RealInvestmentProfitWithdrawSummarySheet($this->report),
        ];
    }
}

trait BuildsRealInvestmentUserRows
{
    protected function categorySummaryRows(string $title, array $summary): array
    {
        return [
            [$title],
            ['Total Users', $summary['user_count']],
            ['Total Real Investment', round($summary['total_real_investment'], 2)],
            ['Total Card Deposit', round($summary['total_card_deposit'], 2)],
            ['Total Profit Earned', round($summary['total_profit_earned'], 2)],
            ['Total Withdrawal', round($summary['total_withdrawal'], 2)],
        ];
    }

    protected function userHeaders(): array
    {
        return [
            'Sr #',
            'User ID',
            'Username',
            'Name',
            'Email',
            'Phone',
            'Profit Status',
            'Withdraw Status',
            'Profit Reason',
            'Withdraw Reason',
            'Investment Count',
            'Total Real Investment',
            'Total Card Deposit',
            'Total Profit Earned',
            'Total Withdrawal',
            'Withdraw - Profit Balance',
            'Withdraw - Level Income',
            'Withdraw - Spread Income',
            'Withdraw - Task Earning',
            'Withdraw - Rank Reward',
            'Withdraw - Other',
        ];
    }

    protected function buildUserDataRows(Collection $users): Collection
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
                $user->phone_number ?? '',
                $user->profit_status,
                $user->withdraw_status,
                $user->profit_reason,
                $user->withdraw_reason,
                $user->investment_count,
                round($user->total_real_investment, 2),
                round($user->total_card_deposit, 2),
                round($user->total_profit_earned, 2),
                round($user->total_withdrawal, 2),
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

    protected function buildUserTotalRow(Collection $users): array
    {
        return [
            'TOTAL',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            $users->sum('investment_count'),
            round((float) $users->sum('total_real_investment'), 2),
            round((float) $users->sum('total_card_deposit'), 2),
            round((float) $users->sum('total_profit_earned'), 2),
            round((float) $users->sum('total_withdrawal'), 2),
            round((float) $users->sum('withdraw_profit_balance'), 2),
            round((float) $users->sum('withdraw_level_income'), 2),
            round((float) $users->sum('withdraw_spread_income'), 2),
            round((float) $users->sum('withdraw_task_earning'), 2),
            round((float) $users->sum('withdraw_rank_reward'), 2),
            round((float) $users->sum('withdraw_other'), 2),
        ];
    }
}

class RealInvestmentCombinedUserSheet implements FromCollection, ShouldAutoSize, WithTitle, WithEvents
{
    use BuildsRealInvestmentUserRows;

    public function __construct(
        private readonly array $report
    ) {}

    public function title(): string
    {
        return 'ON and OFF Users';
    }

    public function collection(): Collection
    {
        $onUsers = $this->report['both_on']['users'];
        $offUsers = $this->report['both_off']['users'];
        $onSummary = $this->report['both_on']['summary'];
        $offSummary = $this->report['both_off']['summary'];

        $rows = collect([
            ['Real Investment Users - OFF and ON (Complete List)'],
            ['Generated At', $this->report['generated_at']],
            ['Note', 'Scroll down for ON users after OFF section'],
            ['', ''],
        ]);

        // OFF section first (so user sees OFF immediately)
        $rows = $rows->concat(collect($this->categorySummaryRows('SECTION 1: PROFIT OFF + WITHDRAW OFF', $offSummary)));
        $rows->push($this->userHeaders());
        $rows = $rows->concat($this->buildUserDataRows($offUsers));
        if ($offUsers->isNotEmpty()) {
            $rows->push($this->buildUserTotalRow($offUsers));
        }

        $rows->push(['', '']);
        $rows->push(['', '']);

        $rows = $rows->concat(collect($this->categorySummaryRows('SECTION 2: PROFIT ON + WITHDRAW ON', $onSummary)));
        $rows->push($this->userHeaders());
        $rows = $rows->concat($this->buildUserDataRows($onUsers));
        if ($onUsers->isNotEmpty()) {
            $rows->push($this->buildUserTotalRow($onUsers));
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        $offCount = $this->report['both_off']['users']->count();
        $onCount = $this->report['both_on']['users']->count();

        // Row layout: title(1), generated(2), note(3), blank(4), off-title(5), off-summary(6-10), off-header(11), off-data(12..), off-total
        $offTitleRow = 5;
        $offHeaderRow = 11;
        $offTotalRow = $offHeaderRow + $offCount + 1;
        $onTitleRow = $offTotalRow + 3;
        $onHeaderRow = $onTitleRow + 6;
        $onTotalRow = $onHeaderRow + $onCount + 1;

        return [
            AfterSheet::class => function (AfterSheet $event) use (
                $offTitleRow, $offHeaderRow, $offTotalRow, $offCount,
                $onTitleRow, $onHeaderRow, $onTotalRow, $onCount
            ): void {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:U1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells("A{$offTitleRow}:U{$offTitleRow}");
                $sheet->getStyle("A{$offTitleRow}")->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle("A{$offTitleRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FCE4D6');

                $sheet->getStyle("A{$offHeaderRow}:U{$offHeaderRow}")->getFont()->setBold(true);
                $sheet->getStyle("A{$offHeaderRow}:U{$offHeaderRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('D9E1F2');

                if ($offCount > 0) {
                    $sheet->getStyle("A{$offTotalRow}:U{$offTotalRow}")->getFont()->setBold(true);
                    $sheet->getStyle("A{$offTotalRow}:U{$offTotalRow}")->getFill()
                        ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FCE4D6');
                }

                $sheet->mergeCells("A{$onTitleRow}:U{$onTitleRow}");
                $sheet->getStyle("A{$onTitleRow}")->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle("A{$onTitleRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E2EFDA');

                $sheet->getStyle("A{$onHeaderRow}:U{$onHeaderRow}")->getFont()->setBold(true);
                $sheet->getStyle("A{$onHeaderRow}:U{$onHeaderRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('D9E1F2');

                if ($onCount > 0) {
                    $sheet->getStyle("A{$onTotalRow}:U{$onTotalRow}")->getFont()->setBold(true);
                    $sheet->getStyle("A{$onTotalRow}:U{$onTotalRow}")->getFill()
                        ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E2EFDA');
                }

                $sheet->freezePane('A12');
            },
        ];
    }
}

class RealInvestmentCategoryUserSheet implements FromCollection, ShouldAutoSize, WithTitle, WithEvents
{
    use BuildsRealInvestmentUserRows;

    private const SUMMARY_ROWS = 7;
    private const HEADER_ROW = 7;

    public function __construct(
        private readonly string $sheetTitle,
        private readonly string $categoryTitle,
        private readonly array $categoryData
    ) {}

    public function title(): string
    {
        return $this->sheetTitle;
    }

    public function collection(): Collection
    {
        $summary = $this->categoryData['summary'];
        $users = $this->categoryData['users'];

        $rows = collect($this->categorySummaryRows($this->categoryTitle, $summary));
        $rows->push($this->userHeaders());

        $rows = $rows->concat($this->buildUserDataRows($users));

        if ($users->isNotEmpty()) {
            $rows->push($this->buildUserTotalRow($users));
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        $userCount = $this->categoryData['users']->count();
        $headerRow = self::HEADER_ROW;
        $totalRow = $headerRow + $userCount + 1;

        return [
            AfterSheet::class => function (AfterSheet $event) use ($headerRow, $totalRow, $userCount): void {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:U1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle('A2:B6')->getFont()->setBold(true);
                $sheet->getStyle('A2:B6')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E2EFDA');

                $sheet->getStyle("A{$headerRow}:U{$headerRow}")->getFont()->setBold(true);
                $sheet->getStyle("A{$headerRow}:U{$headerRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('D9E1F2');

                if ($userCount > 0) {
                    $sheet->getStyle("A{$totalRow}:U{$totalRow}")->getFont()->setBold(true);
                    $sheet->getStyle("A{$totalRow}:U{$totalRow}")->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('FCE4D6');
                }
            },
        ];
    }
}

class RealInvestmentCategoryInvestmentSheet implements FromCollection, ShouldAutoSize, WithTitle, WithEvents
{
    private const HEADER_ROW = 6;

    public function __construct(
        private readonly string $sheetTitle,
        private readonly array $categoryData
    ) {}

    public function title(): string
    {
        return $this->sheetTitle;
    }

    public function collection(): Collection
    {
        $summary = $this->categoryData['summary'];
        $investments = $this->categoryData['investments'];

        $rows = collect([
            [$this->sheetTitle . ' - Investment Wise'],
            ['Total Users', $summary['user_count']],
            ['Total Investments', $investments->count()],
            ['Total Investment Amount', round((float) $investments->sum('investment_amount'), 2)],
            [],
            [
                'Sr #',
                'User ID',
                'Username',
                'Name',
                'Investment ID',
                'Plan Name',
                'Investment Amount',
                'Investment Date',
                'Investment Profit Status',
                'User Profit Status',
                'User Withdraw Status',
            ],
        ]);

        $sr = 1;
        foreach ($investments as $investment) {
            $rows->push([
                $sr++,
                $investment->user_id,
                $investment->username,
                $investment->name,
                $investment->investment_id,
                $investment->plan_name,
                round($investment->investment_amount, 2),
                $investment->investment_date,
                $investment->investment_profit_status,
                $investment->user_profit_status,
                $investment->user_withdraw_status,
            ]);
        }

        if ($investments->isNotEmpty()) {
            $rows->push([]);
            $rows->push([
                'TOTAL',
                '',
                '',
                '',
                $investments->count() . ' investments',
                '',
                round((float) $investments->sum('investment_amount'), 2),
                '',
                '',
                '',
                '',
            ]);
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        $investmentCount = $this->categoryData['investments']->count();
        $headerRow = self::HEADER_ROW;
        $totalRow = $headerRow + $investmentCount + 2;

        return [
            AfterSheet::class => function (AfterSheet $event) use ($headerRow, $totalRow, $investmentCount): void {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:K1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

                $sheet->getStyle('A2:A4')->getFont()->setBold(true);
                $sheet->getStyle('A2:B4')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E2EFDA');

                $sheet->getStyle("A{$headerRow}:K{$headerRow}")->getFont()->setBold(true);
                $sheet->getStyle("A{$headerRow}:K{$headerRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('D9E1F2');

                if ($investmentCount > 0) {
                    $sheet->getStyle("A{$totalRow}:K{$totalRow}")->getFont()->setBold(true);
                    $sheet->getStyle("A{$totalRow}:K{$totalRow}")->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('FCE4D6');
                }
            },
        ];
    }
}

class RealInvestmentProfitWithdrawSummarySheet implements FromCollection, ShouldAutoSize, WithTitle, WithEvents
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
        $bothOn = $this->report['both_on']['summary'];
        $bothOff = $this->report['both_off']['summary'];

        return collect([
            ['Real Investment Profit & Withdraw Status Report'],
            ['Generated At', $this->report['generated_at']],
            [],
            ['Category', 'User Count', 'Total Real Investment', 'Total Card Deposit', 'Total Profit Earned', 'Total Withdrawal'],
            [
                'Profit ON + Withdraw ON',
                $bothOn['user_count'],
                round($bothOn['total_real_investment'], 2),
                round($bothOn['total_card_deposit'], 2),
                round($bothOn['total_profit_earned'], 2),
                round($bothOn['total_withdrawal'], 2),
            ],
            [
                'Profit OFF + Withdraw OFF',
                $bothOff['user_count'],
                round($bothOff['total_real_investment'], 2),
                round($bothOff['total_card_deposit'], 2),
                round($bothOff['total_profit_earned'], 2),
                round($bothOff['total_withdrawal'], 2),
            ],
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:F1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle('A4:F4')->getFont()->setBold(true);
                $sheet->getStyle('A4:F4')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('D9E1F2');

                $sheet->getStyle('A5:F5')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E2EFDA');

                $sheet->getStyle('A6:F6')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FCE4D6');
            },
        ];
    }
}
