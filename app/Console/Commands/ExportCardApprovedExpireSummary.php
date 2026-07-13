<?php

namespace App\Console\Commands;

use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExportCardApprovedExpireSummary extends Command
{
    protected $signature = 'cards:export-approved-expire-summary';
    protected $description = 'Export per-user card summary: approved vs expire vs total (CSV for Excel)';

    public function handle(): int
    {
        $now = Carbon::now();

        $userTable = $this->resolveUserTableName();
        $dir = storage_path('app/reports');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $timestamp = now()->format('Ymd_His');
        $summaryPath = $dir . DIRECTORY_SEPARATOR . "card_approved_expire_summary_{$timestamp}.csv";

        $plansById = Plan::query()->pluck('title', 'id')->toArray();

        $fp = fopen($summaryPath, 'w');
        if ($fp === false) {
            $this->error("Failed to open output file: {$summaryPath}");
            return 1;
        }

        fputcsv($fp, [
            'user_id',
            'username',
            'total_cards_approved_expire',
            'approved_cards_count',
            'approved_plan_titles',
            'expire_cards_count',
            'expired_plan_titles',
            'first_approved_at',
            'last_approved_at',
            'first_expired_at',
            'last_expired_at',
        ]);

        $statuses = ['approved', 'expire'];

        // Aggregate in PHP for correct first/last timestamps.
        $summary = [];

        DB::table('purchase_cards as pc')
            ->join($userTable . ' as u', 'u.id', '=', 'pc.user_id')
            ->select([
                'pc.user_id',
                'u.username',
                'pc.plan_id',
                'pc.status',
                'pc.action_date',
                'pc.created_at',
                'pc.card_expired_at',
            ])
            ->whereIn('pc.status', $statuses)
            ->orderBy('pc.user_id')
            ->orderByDesc('pc.created_at')
            ->chunk(2000, function ($rows) use (&$summary, $plansById, $now) {
                foreach ($rows as $pc) {
                    $userId = (int) $pc->user_id;
                    $planId = is_null($pc->plan_id) ? null : (int) $pc->plan_id;
                    $planTitle = ($planId !== null) ? ($plansById[$planId] ?? null) : null;

                    if (!isset($summary[$userId])) {
                        $summary[$userId] = [
                            'user_id' => $userId,
                            'username' => $pc->username,
                            'total_cards' => 0,
                            'approved_count' => 0,
                            'approved_plans' => [],
                            'expire_count' => 0,
                            'expired_plans' => [],
                            'first_approved_at' => null,
                            'last_approved_at' => null,
                            'first_expired_at' => null,
                            'last_expired_at' => null,
                        ];
                    }

                    $summary[$userId]['total_cards']++;

                    $status = (string) $pc->status;
                    if ($status === 'approved') {
                        $summary[$userId]['approved_count']++;
                        if ($planTitle !== null && $planTitle !== '') {
                            $summary[$userId]['approved_plans'][$planId] = $planTitle;
                        }

                        $dt = $this->parseDateSafe($pc->action_date, $pc->created_at);
                        if ($dt) {
                            if (empty($summary[$userId]['first_approved_at'])) {
                                $summary[$userId]['first_approved_at'] = $dt->toDateTimeString();
                            } else {
                                if ($dt->lessThan(Carbon::parse($summary[$userId]['first_approved_at']))) {
                                    $summary[$userId]['first_approved_at'] = $dt->toDateTimeString();
                                }
                            }

                            if (empty($summary[$userId]['last_approved_at'])) {
                                $summary[$userId]['last_approved_at'] = $dt->toDateTimeString();
                            } else {
                                if ($dt->greaterThan(Carbon::parse($summary[$userId]['last_approved_at']))) {
                                    $summary[$userId]['last_approved_at'] = $dt->toDateTimeString();
                                }
                            }
                        }
                    } elseif ($status === 'expire') {
                        $summary[$userId]['expire_count']++;
                        if ($planTitle !== null && $planTitle !== '') {
                            $summary[$userId]['expired_plans'][$planId] = $planTitle;
                        }

                        // expired command used card_expired_at; fallback to action_date/created_at.
                        $dt = $this->parseDateSafe($pc->card_expired_at, $pc->action_date ?: $pc->created_at);
                        if ($dt) {
                            if (empty($summary[$userId]['first_expired_at'])) {
                                $summary[$userId]['first_expired_at'] = $dt->toDateTimeString();
                            } else {
                                if ($dt->lessThan(Carbon::parse($summary[$userId]['first_expired_at']))) {
                                    $summary[$userId]['first_expired_at'] = $dt->toDateTimeString();
                                }
                            }

                            if (empty($summary[$userId]['last_expired_at'])) {
                                $summary[$userId]['last_expired_at'] = $dt->toDateTimeString();
                            } else {
                                if ($dt->greaterThan(Carbon::parse($summary[$userId]['last_expired_at']))) {
                                    $summary[$userId]['last_expired_at'] = $dt->toDateTimeString();
                                }
                            }
                        }
                    }
                }
            });

        // Sort by total desc (Excel friendly).
        uasort($summary, function ($a, $b) {
            return ((int) $b['total_cards']) <=> ((int) $a['total_cards']);
        });

        foreach ($summary as $s) {
            $approvedPlanTitles = !empty($s['approved_plans'])
                ? implode(', ', array_values($s['approved_plans']))
                : '';
            $expiredPlanTitles = !empty($s['expired_plans'])
                ? implode(', ', array_values($s['expired_plans']))
                : '';

            fputcsv($fp, [
                $s['user_id'],
                $s['username'],
                $s['total_cards'],
                $s['approved_count'],
                $approvedPlanTitles,
                $s['expire_count'],
                $expiredPlanTitles,
                $s['first_approved_at'],
                $s['last_approved_at'],
                $s['first_expired_at'],
                $s['last_expired_at'],
            ]);
        }

        fclose($fp);

        $this->info("User table used: {$userTable}");
        $this->info("Summary CSV created: {$summaryPath}");

        return 0;
    }

    private function parseDateSafe($primary, $fallback): ?Carbon
    {
        $primaryVal = is_string($primary) ? trim($primary) : $primary;
        $fallbackVal = is_string($fallback) ? trim($fallback) : $fallback;

        $candidate = $primaryVal ?: $fallbackVal;
        if (empty($candidate)) {
            return null;
        }

        try {
            return Carbon::parse($candidate);
        } catch (\Throwable $e) {
            return null;
        }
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

