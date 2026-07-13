<?php

namespace App\Console\Commands;

use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExportExpiredCardPurchaseHistory extends Command
{
    protected $signature = 'cards:export-expired-purchase-history {--include-expired-by-date=0 : Also include approved cards whose card_expired_at <= NOW()}';
    protected $description = 'Export users who expired their card (status=expire) to CSV (Excel-ready)';

    public function handle(): int
    {
        $now = Carbon::now();
        $includeExpiredByDate = (int) $this->option('include-expired-by-date') === 1;

        // Detect non-standard user table name (if `users` table doesn't exist).
        $userTable = $this->resolveUserTableName();

        $dir = storage_path('app/reports');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $timestamp = now()->format('Ymd_His');
        $summaryPath = $dir . DIRECTORY_SEPARATOR . "card_expired_summary_{$timestamp}.csv";
        $detailPath = $dir . DIRECTORY_SEPARATOR . "card_expired_details_{$timestamp}.csv";

        $plansById = Plan::query()->pluck('title', 'id')->toArray();

        $includeStatuses = ['expire'];
        if ($includeExpiredByDate) {
            // If enabled, include approved rows whose card_expired_at <= NOW().
            // We still keep the base filter around purchase_cards rows.
            $includeStatuses[] = 'approved';
        }

        // Detail CSV
        $detailFp = fopen($detailPath, 'w');
        if ($detailFp === false) {
            $this->error("Failed to open file for writing: {$detailPath}");
            return 1;
        }

        fputcsv($detailFp, [
            'purchase_card_id',
            'user_id',
            'username',
            'plan_id',
            'plan_title',
            'amount',
            'payment_method',
            'trx',
            'trans_id',
            'status',
            'action_date',
            'action_by',
            'purchase_created_at',
            'card_expired_at',
        ]);

        // Summary aggregates in PHP (for correctness & flexibility).
        $summary = [];

        $query = DB::table('purchase_cards as pc')
            ->join($userTable . ' as u', 'u.id', '=', 'pc.user_id')
            ->select([
                'pc.id as purchase_card_id',
                'pc.user_id',
                'u.username',
                'pc.plan_id',
                'pc.amount',
                'pc.payment_method',
                'pc.trx',
                'pc.trans_id',
                'pc.status',
                'pc.action_date',
                'pc.action_by',
                'pc.created_at as purchase_created_at',
                'pc.card_expired_at',
            ])
            ->whereIn('pc.status', $includeStatuses);

        if ($includeExpiredByDate) {
            // If status is approved but expired by date, include; otherwise only status=expire.
            $query->where(function ($q) use ($now) {
                $q->where('pc.status', 'expire')
                    ->orWhere(function ($q2) use ($now) {
                        $q2->where('pc.status', 'approved')
                            ->whereNotNull('pc.card_expired_at')
                            ->where('pc.card_expired_at', '<=', $now);
                    });
            });
        }

        $query->orderBy('pc.user_id')->orderByDesc('pc.created_at');

        $query->chunk(1000, function ($rows) use ($detailFp, &$summary, $plansById, $now) {
            foreach ($rows as $pc) {
                $planId = is_null($pc->plan_id) ? null : (int) $pc->plan_id;
                $planTitle = ($planId !== null) ? ($plansById[$planId] ?? null) : null;

                // We compute "expired state" primarily from status=expire; if include-expired-by-date
                // is enabled, those approved-by-date rows also count as expired.
                $isExpired = ((string) $pc->status === 'expire');
                if (!$isExpired && !empty($pc->card_expired_at)) {
                    $isExpired = Carbon::parse($pc->card_expired_at)->lessThanOrEqualTo($now);
                }

                fputcsv($detailFp, [
                    $pc->purchase_card_id,
                    $pc->user_id,
                    $pc->username,
                    $pc->plan_id,
                    $planTitle,
                    $pc->amount,
                    $pc->payment_method,
                    $pc->trx,
                    $pc->trans_id,
                    $pc->status,
                    $pc->action_date,
                    $pc->action_by,
                    $pc->purchase_created_at,
                    $pc->card_expired_at,
                ]);

                if (!isset($summary[$pc->user_id])) {
                    $summary[$pc->user_id] = [
                        'user_id' => $pc->user_id,
                        'username' => $pc->username,
                        'total_expired_cards' => 0,
                        'expired_plan_titles' => [],
                        'first_expired_at' => null,
                        'last_expired_at' => null,
                    ];
                }

                if ($isExpired) {
                    $summary[$pc->user_id]['total_expired_cards']++;

                    if ($planTitle !== null && $planTitle !== '') {
                        $summary[$pc->user_id]['expired_plan_titles'][$planId] = $planTitle;
                    }

                    $dt = !empty($pc->card_expired_at) ? Carbon::parse($pc->card_expired_at) : null;
                    if ($dt) {
                        if (empty($summary[$pc->user_id]['first_expired_at'])) {
                            $summary[$pc->user_id]['first_expired_at'] = $dt->toDateTimeString();
                        } else {
                            $currentFirst = Carbon::parse($summary[$pc->user_id]['first_expired_at']);
                            if ($dt->lessThan($currentFirst)) {
                                $summary[$pc->user_id]['first_expired_at'] = $dt->toDateTimeString();
                            }
                        }

                        if (empty($summary[$pc->user_id]['last_expired_at'])) {
                            $summary[$pc->user_id]['last_expired_at'] = $dt->toDateTimeString();
                        } else {
                            $currentLast = Carbon::parse($summary[$pc->user_id]['last_expired_at']);
                            if ($dt->greaterThan($currentLast)) {
                                $summary[$pc->user_id]['last_expired_at'] = $dt->toDateTimeString();
                            }
                        }
                    }
                }
            }
        });

        fclose($detailFp);

        // Summary CSV
        $summaryFp = fopen($summaryPath, 'w');
        if ($summaryFp === false) {
            $this->error("Failed to open file for writing: {$summaryPath}");
            return 1;
        }

        fputcsv($summaryFp, [
            'user_id',
            'username',
            'total_expired_cards',
            'expired_plan_titles',
            'first_expired_at',
            'last_expired_at',
        ]);

        // stable output
        ksort($summary);
        foreach ($summary as $s) {
            $expiredPlanTitles = !empty($s['expired_plan_titles'])
                ? implode(', ', array_values($s['expired_plan_titles']))
                : '';

            fputcsv($summaryFp, [
                $s['user_id'],
                $s['username'],
                $s['total_expired_cards'],
                $expiredPlanTitles,
                $s['first_expired_at'],
                $s['last_expired_at'],
            ]);
        }

        fclose($summaryFp);

        $this->info("User table used: {$userTable}");
        $this->info("Expired summary CSV: {$summaryPath}");
        $this->info("Expired details CSV: {$detailPath}");

        return 0;
    }

    private function resolveUserTableName(): string
    {
        $candidates = ['users', 'user', 'tbl_users', 'tbl_user'];

        $tables = DB::select('SHOW TABLES');
        $existing = [];
        foreach ($tables as $row) {
            $vals = (array) $row;
            $existing[] = array_values($vals)[0] ?? null;
        }
        $existing = array_values(array_filter($existing));

        foreach ($candidates as $t) {
            foreach ($existing as $ex) {
                if (strcasecmp($ex, $t) === 0) {
                    return $ex;
                }
            }
        }

        foreach ($existing as $t) {
            $hasUsername = DB::selectOne(
                'SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
                [$t, 'username']
            );
            if (!$hasUsername) {
                continue;
            }

            $hasId = DB::selectOne(
                'SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
                [$t, 'id']
            );
            if ($hasId) {
                return $t;
            }
        }

        return 'users';
    }
}

