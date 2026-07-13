<?php

namespace App\Console\Commands;

use App\Export\RealInvestmentProfitWithdrawReportExport;
use App\Services\RealInvestmentProfitWithdrawReportService;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class ExportRealInvestmentProfitWithdrawReport extends Command
{
    protected $signature = 'report:real-profit-withdraw';

    protected $description = 'Export real investment profit/withdraw ON-OFF user report to Excel (storage/app/reports)';

    public function handle(RealInvestmentProfitWithdrawReportService $reportService): int
    {
        $this->info('Building real investment profit & withdraw report...');

        $report = $reportService->build();

        $dir = storage_path('app/reports');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $timestamp = now()->format('Ymd_His');
        $filename = "real_profit_withdraw_report_{$timestamp}.xlsx";
        $relativePath = "reports/{$filename}";
        $fullPath = storage_path("app/{$relativePath}");

        Excel::store(
            new RealInvestmentProfitWithdrawReportExport($report),
            $relativePath,
            'local',
            \Maatwebsite\Excel\Excel::XLSX
        );

        $bothOn = $report['both_on']['summary'];
        $bothOff = $report['both_off']['summary'];

        $this->newLine();
        $this->info('Profit ON + Withdraw ON: ' . $bothOn['user_count'] . ' users');
        $this->line('  Real Investment: $' . number_format($bothOn['total_real_investment'], 2));
        $this->line('  Withdrawals: $' . number_format($bothOn['total_withdrawal'], 2));

        $this->newLine();
        $this->info('Profit OFF + Withdraw OFF: ' . $bothOff['user_count'] . ' users');
        $this->line('  Real Investment: $' . number_format($bothOff['total_real_investment'], 2));
        $this->line('  Withdrawals: $' . number_format($bothOff['total_withdrawal'], 2));

        $this->newLine();
        $this->info("File saved: {$fullPath}");

        return self::SUCCESS;
    }
}
