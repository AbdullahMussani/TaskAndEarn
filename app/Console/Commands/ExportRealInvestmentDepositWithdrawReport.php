<?php

namespace App\Console\Commands;

use App\Export\RealInvestmentDepositWithdrawReportExport;
use App\Services\RealInvestmentDepositWithdrawReportService;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class ExportRealInvestmentDepositWithdrawReport extends Command
{
    protected $signature = 'report:real-deposit-withdraw';

    protected $description = 'Export real investment deposit vs total withdrawal report';

    public function handle(RealInvestmentDepositWithdrawReportService $reportService): int
    {
        $this->info('Building deposit vs withdrawal report...');

        $report = $reportService->build();
        $s = $report['summary'];

        $dir = storage_path('app/reports');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $timestamp = now()->format('Ymd_His');
        $filename = "real_deposit_withdraw_report_{$timestamp}.xlsx";
        $relativePath = "reports/{$filename}";
        $fullPath = storage_path("app/{$relativePath}");

        Excel::store(
            new RealInvestmentDepositWithdrawReportExport($report),
            $relativePath,
            'local',
            \Maatwebsite\Excel\Excel::XLSX
        );

        $this->newLine();
        $this->info('Total users: ' . $s['total_users']);
        $this->info('Total real investment: $' . number_format($s['total_real_investment'], 2));
        $this->info('Total withdrawal: $' . number_format($s['total_withdrawal'], 2));
        $this->info('Users withdrawn more than deposit: ' . $s['users_withdrawn_more_than_deposit']);
        $this->newLine();
        $this->info("File saved: {$fullPath}");

        return self::SUCCESS;
    }
}
