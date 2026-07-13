<?php

namespace App\Console\Commands;

use App\Export\RealInvestmentRecoveryReportExport;
use App\Services\RealInvestmentRecoveryReportService;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class ExportRealInvestmentRecoveryReport extends Command
{
    protected $signature = 'report:real-investment-recovery';

    protected $description = 'Export real investment recovery report (profit earned vs invested)';

    public function handle(RealInvestmentRecoveryReportService $reportService): int
    {
        $this->info('Building real investment recovery report...');

        $report = $reportService->build();
        $summary = $report['summary'];

        $dir = storage_path('app/reports');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $timestamp = now()->format('Ymd_His');
        $filename = "real_investment_recovery_report_{$timestamp}.xlsx";
        $relativePath = "reports/{$filename}";
        $fullPath = storage_path("app/{$relativePath}");

        Excel::store(
            new RealInvestmentRecoveryReportExport($report),
            $relativePath,
            'local',
            \Maatwebsite\Excel\Excel::XLSX
        );

        $this->newLine();
        $this->info('Total users: ' . $summary['total_users']);
        $this->info('Fully recovered: ' . $summary['fully_recovered_users']);
        $this->info('Not recovered yet: ' . $summary['not_recovered_users']);
        $this->newLine();
        $this->info("File saved: {$fullPath}");

        return self::SUCCESS;
    }
}
