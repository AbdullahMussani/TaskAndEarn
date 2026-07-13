<?php

namespace App\Console\Commands;

use App\Export\UserAvailableBalanceExport;
use App\Services\UserAvailableBalanceService;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class ExportUserAvailableBalances extends Command
{
    protected $signature = 'balances:export-available
                            {--all : Include users with zero balance in all columns}
                            {--active-only : Only users with status=active}
                            {--format=xlsx : xlsx or csv}';

    protected $description = 'Export all users available balances to Excel/CSV (storage/app/reports)';

    public function handle(UserAvailableBalanceService $balanceService): int
    {
        $format = strtolower((string) $this->option('format'));
        if (! in_array($format, ['xlsx', 'csv'], true)) {
            $this->error('Invalid --format. Use xlsx or csv.');

            return self::FAILURE;
        }

        $onlyNonZero = ! $this->option('all');
        $activeOnly = (bool) $this->option('active-only');

        $this->info('Calculating available balances…');

        $rows = $balanceService->fetch($onlyNonZero, $activeOnly);
        $userCount = max(0, $rows->count() - 1);

        $dir = storage_path('app/reports');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $timestamp = now()->format('Ymd_His');
        $filename = "user_available_balances_{$timestamp}.{$format}";
        $relativePath = "reports/{$filename}";
        $fullPath = storage_path("app/{$relativePath}");

        $export = new UserAvailableBalanceExport($rows);

        if ($format === 'csv') {
            Excel::store($export, $relativePath, 'local', \Maatwebsite\Excel\Excel::CSV);
        } else {
            Excel::store($export, $relativePath, 'local', \Maatwebsite\Excel\Excel::XLSX);
        }

        $this->newLine();
        $this->info("Users exported: {$userCount}");
        $this->info("File saved: {$fullPath}");
        $this->line('Open in Excel or download from server storage/app/reports/');

        return self::SUCCESS;
    }
}
