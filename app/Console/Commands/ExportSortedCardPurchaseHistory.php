<?php

namespace App\Console\Commands;

use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExportSortedCardPurchaseHistory extends Command
{
    protected $signature = 'cards:export-sorted-purchase-history {--include-pending=1 : Include pending rows too} {--include-expired-by-date=0 : Also include approved rows whose card_expired_at <= NOW()} {--only-summary=0 : Generate ONLY approved+expire summary CSV} {--kyc-status=approved : Take phone from kycs.status (approved only) | use kyc-status=all for any status}';
    protected $description = 'Export card history to CSV for Excel (full history + expired + approved/expire totals)';

    public function handle(): int
    {
        $now = Carbon::now();
        $includePending = (int) $this->option('include-pending') === 1;
        $includeExpiredByDate = (int) $this->option('include-expired-by-date') === 1;
        $onlySummary = (int) $this->option('only-summary') === 1;
        $kycStatus = (string) $this->option('kyc-status');

        // Some deployments keep username in a non-standard table name.
        $userTable = $this->resolveUserTableName();

        $dir = storage_path('app/reports');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $timestamp = now()->format('Ymd_His');
        $historyPath = $dir . DIRECTORY_SEPARATOR . "card_purchase_history_sorted_{$timestamp}.csv";
        $expiredSummaryPath = $dir . DIRECTORY_SEPARATOR . "card_expired_summary_{$timestamp}.csv";
        $expiredDetailsPath = $dir . DIRECTORY_SEPARATOR . "card_expired_details_{$timestamp}.csv";
        $approvedExpireSummaryPath = $dir . DIRECTORY_SEPARATOR . "card_approved_expire_summary_{$timestamp}.csv";

        $plansById = Plan::query()->pluck('title', 'id')->toArray();
        // Latest KYC phone (per user_id) for summary sheet.
        $phonesByUserId = $this->fetchLatestKycPhoneNumbers($kycStatus);

        if (!$onlySummary) {
            // =========================================================
            // 1) Full sorted purchase history
            // =========================================================
            $historyFp = fopen($historyPath, 'w');
            if ($historyFp === false) {
                $this->error("Failed to open output file: {$historyPath}");
                return 1;
            }

            fputcsv($historyFp, [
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
                'state_now',
            ]);

            // Status filter
            // - By default include pending too for "full history"
            $statuses = ['approved', 'expire', 'cancel', 'revert', 'on_hold'];
            if ($includePending) {
                $statuses[] = 'pending';
            }

            // Export sorted: user_id asc, created_at desc (latest first per user)
            DB::table('purchase_cards as pc')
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
                ->whereIn('pc.status', $statuses)
                ->orderBy('pc.user_id')
                ->orderByDesc('pc.created_at')
                ->chunk(1000, function ($rows) use ($historyFp, $plansById, $now) {
                    foreach ($rows as $pc) {
                        $planId = is_null($pc->plan_id) ? null : (int) $pc->plan_id;
                        $planTitle = ($planId !== null) ? ($plansById[$planId] ?? null) : null;

                        $expiredByStatus = ((string) $pc->status === 'expire');
                        $expiredByDate = false;
                        if (!empty($pc->card_expired_at)) {
                            $expiredByDate = Carbon::parse($pc->card_expired_at)->lessThanOrEqualTo($now);
                        }
                        $stateNow = ($expiredByStatus || $expiredByDate) ? 'expired' : 'active_now';

                        fputcsv($historyFp, [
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
                            $stateNow,
                        ]);
                    }
                });

            fclose($historyFp);

            // =========================================================
            // 2) Expired summary + details (status=expire, optional by date)
            // =========================================================
            $expiredStatuses = ['expire'];
            if ($includeExpiredByDate) {
                $expiredStatuses[] = 'approved';
            }

            $expiredDetailsFp = fopen($expiredDetailsPath, 'w');
            if ($expiredDetailsFp === false) {
                $this->error("Failed to open output file: {$expiredDetailsPath}");
                return 1;
            }

            fputcsv($expiredDetailsFp, [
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

            $expiredSummary = [];

            DB::table('purchase_cards as pc')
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
                ->whereIn('pc.status', $expiredStatuses)
                ->orderBy('pc.user_id')
                ->orderByDesc('pc.created_at')
                ->chunk(2000, function ($rows) use ($expiredDetailsFp, &$expiredSummary, $plansById, $now, $includeExpiredByDate) {
                    foreach ($rows as $pc) {
                        $planId = is_null($pc->plan_id) ? null : (int) $pc->plan_id;
                        $planTitle = ($planId !== null) ? ($plansById[$planId] ?? null) : null;

                        // isExpiredForReport:
                        // - status=expire always counts
                        // - if includeExpiredByDate=1: approved rows with card_expired_at <= NOW count too
                        $isExpiredForReport = ((string) $pc->status === 'expire');
                        if (!$isExpiredForReport && $includeExpiredByDate) {
                            if (!empty($pc->card_expired_at)) {
                                $isExpiredForReport = Carbon::parse($pc->card_expired_at)->lessThanOrEqualTo($now);
                            }
                        }

                        // Still write detail row only when it is considered expired for report
                        if (!$isExpiredForReport) {
                            continue;
                        }

                        fputcsv($expiredDetailsFp, [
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

                        $userId = (int) $pc->user_id;
                        if (!isset($expiredSummary[$userId])) {
                            $expiredSummary[$userId] = [
                                'user_id' => $userId,
                                'username' => $pc->username,
                                'total_expired_cards' => 0,
                                'expired_plan_titles' => [],
                                'first_expired_at' => null,
                                'last_expired_at' => null,
                            ];
                        }

                        $expiredSummary[$userId]['total_expired_cards']++;

                        if ($planTitle !== null && $planTitle !== '') {
                            $expiredSummary[$userId]['expired_plan_titles'][$planId] = $planTitle;
                        }

                        $dt = $this->parseDateSafe($pc->card_expired_at, $pc->action_date ?: $pc->purchase_created_at);
                        if ($dt) {
                            if (empty($expiredSummary[$userId]['first_expired_at']) || $dt->lessThan(Carbon::parse($expiredSummary[$userId]['first_expired_at']))) {
                                $expiredSummary[$userId]['first_expired_at'] = $dt->toDateTimeString();
                            }
                            if (empty($expiredSummary[$userId]['last_expired_at']) || $dt->greaterThan(Carbon::parse($expiredSummary[$userId]['last_expired_at']))) {
                                $expiredSummary[$userId]['last_expired_at'] = $dt->toDateTimeString();
                            }
                        }
                    }
                });

            fclose($expiredDetailsFp);

            $expiredSummaryFp = fopen($expiredSummaryPath, 'w');
            if ($expiredSummaryFp === false) {
                $this->error("Failed to open output file: {$expiredSummaryPath}");
                return 1;
            }

            fputcsv($expiredSummaryFp, [
                'user_id',
                'username',
                'total_expired_cards',
                'expired_plan_titles',
                'first_expired_at',
                'last_expired_at',
            ]);

            uasort($expiredSummary, function ($a, $b) {
                return ((int) $b['total_expired_cards']) <=> ((int) $a['total_expired_cards']);
            });

            foreach ($expiredSummary as $s) {
                $expiredPlanTitles = !empty($s['expired_plan_titles'])
                    ? implode(', ', array_values($s['expired_plan_titles']))
                    : '';
                fputcsv($expiredSummaryFp, [
                    $s['user_id'],
                    $s['username'],
                    $s['total_expired_cards'],
                    $expiredPlanTitles,
                    $s['first_expired_at'],
                    $s['last_expired_at'],
                ]);
            }

            fclose($expiredSummaryFp);
        }

        // =========================================================
        // 3) Approved + Expire totals per user
        // =========================================================
        $approvedExpireSummary = [];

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
            ->whereIn('pc.status', ['approved', 'expire'])
            ->orderBy('pc.user_id')
            ->orderByDesc('pc.created_at')
            ->chunk(2000, function ($rows) use (&$approvedExpireSummary, $plansById, $phonesByUserId) {
                foreach ($rows as $pc) {
                    $userId = (int) $pc->user_id;
                    $planId = is_null($pc->plan_id) ? null : (int) $pc->plan_id;
                    $planTitle = ($planId !== null) ? ($plansById[$planId] ?? null) : null;

                    if (!isset($approvedExpireSummary[$userId])) {
                        $approvedExpireSummary[$userId] = [
                            'user_id' => $userId,
                            'username' => $pc->username,
                            'phone_number' => $phonesByUserId[$userId] ?? '',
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

                    $approvedExpireSummary[$userId]['total_cards']++;

                    $status = (string) $pc->status;
                    if ($status === 'approved') {
                        $approvedExpireSummary[$userId]['approved_count']++;
                        if ($planTitle !== null && $planTitle !== '') {
                            $approvedExpireSummary[$userId]['approved_plans'][$planId] = $planTitle;
                        }

                        $dt = $this->parseDateSafe($pc->action_date, $pc->created_at);
                        if ($dt) {
                            if (empty($approvedExpireSummary[$userId]['first_approved_at']) || $dt->lessThan(Carbon::parse($approvedExpireSummary[$userId]['first_approved_at']))) {
                                $approvedExpireSummary[$userId]['first_approved_at'] = $dt->toDateTimeString();
                            }
                            if (empty($approvedExpireSummary[$userId]['last_approved_at']) || $dt->greaterThan(Carbon::parse($approvedExpireSummary[$userId]['last_approved_at']))) {
                                $approvedExpireSummary[$userId]['last_approved_at'] = $dt->toDateTimeString();
                            }
                        }
                    } elseif ($status === 'expire') {
                        $approvedExpireSummary[$userId]['expire_count']++;
                        if ($planTitle !== null && $planTitle !== '') {
                            $approvedExpireSummary[$userId]['expired_plans'][$planId] = $planTitle;
                        }

                        $dt = $this->parseDateSafe($pc->card_expired_at, $pc->action_date ?: $pc->created_at);
                        if ($dt) {
                            if (empty($approvedExpireSummary[$userId]['first_expired_at']) || $dt->lessThan(Carbon::parse($approvedExpireSummary[$userId]['first_expired_at']))) {
                                $approvedExpireSummary[$userId]['first_expired_at'] = $dt->toDateTimeString();
                            }
                            if (empty($approvedExpireSummary[$userId]['last_expired_at']) || $dt->greaterThan(Carbon::parse($approvedExpireSummary[$userId]['last_expired_at']))) {
                                $approvedExpireSummary[$userId]['last_expired_at'] = $dt->toDateTimeString();
                            }
                        }
                    }
                }
            });

        $approvedExpireSummaryFp = fopen($approvedExpireSummaryPath, 'w');
        if ($approvedExpireSummaryFp === false) {
            $this->error("Failed to open output file: {$approvedExpireSummaryPath}");
            return 1;
        }

        fputcsv($approvedExpireSummaryFp, [
            'user_id',
            'username',
            'phone_number',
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

        uasort($approvedExpireSummary, function ($a, $b) {
            return ((int) $b['total_cards']) <=> ((int) $a['total_cards']);
        });

        foreach ($approvedExpireSummary as $s) {
            $approvedPlanTitles = !empty($s['approved_plans'])
                ? implode(', ', array_values($s['approved_plans']))
                : '';
            $expiredPlanTitles = !empty($s['expired_plans'])
                ? implode(', ', array_values($s['expired_plans']))
                : '';

            fputcsv($approvedExpireSummaryFp, [
                $s['user_id'],
                $s['username'],
                $s['phone_number'],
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

        fclose($approvedExpireSummaryFp);

        $this->info("User table used: {$userTable}");
        $this->info("Approved+Expire summary CSV: {$approvedExpireSummaryPath}");
        if (!$onlySummary) {
            $this->info("Full history CSV: {$historyPath}");
            $this->info("Expired summary CSV: {$expiredSummaryPath}");
            $this->info("Expired details CSV: {$expiredDetailsPath}");
        }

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

    /**
     * Fetch latest (by id) KYC phone number per user_id.
     * If kycs row exists, it returns phone_number; otherwise empty string.
     */
    private function fetchLatestKycPhoneNumbers(string $kycStatus): array
    {
        // If kycs table doesn't exist for some reason, avoid crashing.
        try {
            if (strtolower($kycStatus) === 'all') {
                $rows = DB::select("
                    SELECT t.user_id, k.phone_number
                    FROM (
                        SELECT user_id, MAX(id) AS id
                        FROM kycs
                        GROUP BY user_id
                    ) t
                    JOIN kycs k ON k.id = t.id
                ");
            } else {
                $rows = DB::select("
                    SELECT t.user_id, k.phone_number
                    FROM (
                        SELECT user_id, MAX(id) AS id
                        FROM kycs
                        WHERE status = ?
                        GROUP BY user_id
                    ) t
                    JOIN kycs k ON k.id = t.id
                ", [$kycStatus]);
            }
        } catch (\Throwable $e) {
            return [];
        }

        $phones = [];
        foreach ($rows as $row) {
            $phones[(int) $row->user_id] = $row->phone_number ?? '';
        }

        return $phones;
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

        // Fallback: pick any table that contains `username` and `id`.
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

