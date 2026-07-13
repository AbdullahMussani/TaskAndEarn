<?php

namespace App\Services;

use App\Models\CampaignPromo;
use App\Models\Investment;
use App\Models\User;
use Carbon\Carbon;

class EidQurbanPromoService
{
    private const DEFAULT_PKR_RATE = 270;

    /** @var array<string, array<string, mixed>>|null */
    private ?array $promosRequestCache = null;

    /**
     * Built-in Qurban promos (fixed window via start()/end()).
     *
     * @return array<string, array<string, mixed>>
     */
    private function builtInPromos(): array
    {
        return [
            'full_cow' => [
                'title' => 'Full Cow Promo',
                'personal_target' => 50000,
                'level_caps' => [1 => 600000, 2 => 200000, 3 => 200000],
                'reward' => 'Full Cow OR Rs. 100,000 Cash',
                'reward_cash_pkr' => 100000,
            ],
            'goat' => [
                'title' => 'Bakra (Goat) Promo',
                'personal_target' => 25000,
                'level_caps' => [1 => 360000, 2 => 120000, 3 => 120000],
                'reward' => 'Full Bakra OR Rs. 50,000 Cash',
                'reward_cash_pkr' => 50000,
            ],
            'premium_camel' => [
                'title' => 'Premium Camel Promo',
                'personal_target' => 50000,
                'level_caps' => [1 => 900000, 2 => 300000, 3 => 300000],
                'reward' => 'Full Camel OR Rs. 150,000 Cash',
                'reward_cash_pkr' => 150000,
            ],
            'camel_share' => [
                'title' => 'Camel Share Promo',
                'personal_target' => 25000,
                'level_caps' => [1 => 300000, 2 => 100000, 3 => 100000],
                'reward' => 'Camel Share OR Rs. 50,000 Cash',
                'reward_cash_pkr' => 50000,
            ],
            'cow_share' => [
                'title' => 'Cow Share Promo',
                'personal_target' => 10000,
                'level_caps' => [1 => 180000, 2 => 60000, 3 => 60000],
                'reward' => 'Cow Share OR Rs. 15,000 Cash',
                'reward_cash_pkr' => 15000,
            ],
        ];
    }

    private function isBuiltInPromoCode(string $code): bool
    {
        return array_key_exists($code, $this->builtInPromos());
    }

    /** Built-in Eid/Qurban promos are admin-only; not shown on the user progress page. */
    public function isUserFacingPromoCode(string $code): bool
    {
        return $this->isValidPromoCode($code) && ! $this->isBuiltInPromoCode($code);
    }

    public function hasActiveCampaignPromos(): bool
    {
        return CampaignPromo::query()
            ->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->exists();
    }

    /** User-facing custom promo that is active and within its start/end dates. */
    public function isPromoInDisplayWindow(string $code): bool
    {
        if (! $this->isUserFacingPromoCode($code)) {
            return false;
        }

        $row = CampaignPromo::where('code', $code)->first();
        if (! $row || ! $row->is_active) {
            return false;
        }

        return Carbon::now()->between(
            $row->starts_at->copy()->startOfDay(),
            $row->ends_at->copy()->endOfDay()
        );
    }

    /**
     * Team caps for DB campaigns: only levels with PKR greater than 0 are used (live UI shows these only).
     *
     * @return array<int, int>
     */
    public static function levelCapsFromCampaignRow(CampaignPromo $row): array
    {
        $caps = [];
        for ($i = 1; $i <= 10; $i++) {
            $attr = 'level_' . $i . '_cap_pkr';
            $raw = $row->{$attr};
            if ($raw === null) {
                continue;
            }
            $v = (int) $raw;
            if ($v > 0) {
                $caps[$i] = $v;
            }
        }
        ksort($caps);

        return $caps;
    }

    /**
     * Built-in Qurban promos for admin reference (code + title).
     *
     * @return array<int, array{code: string, title: string}>
     */
    public function builtInPromoCatalog(): array
    {
        $out = [];
        foreach ($this->builtInPromos() as $code => $def) {
            $out[] = ['code' => $code, 'title' => $def['title']];
        }

        return $out;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function promos(): array
    {
        if ($this->promosRequestCache !== null) {
            return $this->promosRequestCache;
        }

        $merged = $this->builtInPromos();

        foreach (CampaignPromo::orderBy('id')->get() as $row) {
            $merged[$row->code] = [
                'title' => $row->name,
                'personal_target' => (int) $row->personal_target_pkr,
                'level_caps' => self::levelCapsFromCampaignRow($row),
                'reward' => $row->reward_text ?: $row->name,
                'reward_cash_pkr' => $row->reward_cash_pkr,
                'start' => $row->starts_at->copy()->startOfDay(),
                'end' => $row->ends_at->copy()->endOfDay(),
            ];
        }

        return $this->promosRequestCache = $merged;
    }

    public function promoStart(string $code): Carbon
    {
        $p = $this->promos()[$code] ?? null;
        if (! $p) {
            return $this->start();
        }

        return isset($p['start']) && $p['start'] instanceof Carbon
            ? $p['start']->copy()
            : $this->start();
    }

    public function promoEnd(string $code): Carbon
    {
        $p = $this->promos()[$code] ?? null;
        if (! $p) {
            return $this->end();
        }

        return isset($p['end']) && $p['end'] instanceof Carbon
            ? $p['end']->copy()
            : $this->end();
    }

    /**
     * PKR amount for eid-reward withdrawal when user wins; null = no automated cash payout.
     */
    public function rewardCashPkrForWithdraw(string $promoCode): ?int
    {
        if (! $this->isValidPromoCode($promoCode)) {
            return null;
        }
        $p = $this->promos()[$promoCode];
        if (! array_key_exists('reward_cash_pkr', $p)) {
            return null;
        }
        $v = $p['reward_cash_pkr'];

        return $v === null ? null : (int) $v;
    }

    /**
     * Promos admin may attach to a new investment (built-in always; custom when active).
     * Date windows still control qualifying PKR on investments, not whether the code appears in the list.
     */
    public function isAdminSelectablePromoCode(string $code): bool
    {
        if (! $this->isValidPromoCode($code)) {
            return false;
        }
        if ($this->isBuiltInPromoCode($code)) {
            return true;
        }
        $row = CampaignPromo::where('code', $code)->first();

        return $row && $row->is_active && $this->isPromoInDisplayWindow($code);
    }

    /**
     * @return array<int, array{code: string, title: string}>
     */
    public function selectablePromosForAdmin(): array
    {
        $out = [];
        foreach ($this->builtInPromos() as $code => $def) {
            $out[] = ['code' => $code, 'title' => $def['title'] . ' (Qurban)'];
        }
        foreach (CampaignPromo::where('is_active', true)->orderBy('name')->get() as $row) {
            if ($this->isPromoInDisplayWindow($row->code)) {
                $out[] = ['code' => $row->code, 'title' => $row->name];
            }
        }

        return $out;
    }

    /**
     * All custom campaigns visible on the user Promo Progress page (active + in date window).
     *
     * @return string[]
     */
    public function promoCodesForDisplay(User $user): array
    {
        $codes = [];

        foreach (CampaignPromo::query()
            ->where('is_active', true)
            ->orderBy('ends_at')
            ->orderBy('name')
            ->get() as $row) {
            if ($this->isPromoInDisplayWindow($row->code)) {
                $codes[] = $row->code;
            }
        }

        return $codes;
    }

    /**
     * Promo active window.
     */
    public function start(): Carbon
    {
        return Carbon::create(2026, 5, 1)->startOfDay();
    }

    public function end(): Carbon
    {
        return Carbon::create(2026, 5, 15)->endOfDay();
    }

    /**
     * User promo UI (Investments button, progress page) — true when at least one campaign is in window.
     */
    public function isUiActive(?User $user = null): bool
    {
        if ($user === null) {
            return $this->hasActiveCampaignPromos();
        }

        return $this->promoCodesForDisplay($user) !== [];
    }

    public function isValidPromoCode(?string $code): bool
    {
        if (! $code) {
            return false;
        }

        return array_key_exists($code, $this->promos());
    }

    public function qualifyingPkr(Investment $inv, string $promoCode): float
    {
        // Strict promo_code match required for personal deposit
        if ($inv->promo_code !== $promoCode) {
            return 0.0;
        }
        if (strtolower(trim((string) ($inv->invest_type ?? ''))) !== 'real') {
            return 0.0;
        }
        if ($inv->status !== 'approved') {
            return 0.0;
        }

        $d = $inv->created_at ? Carbon::parse($inv->created_at) : Carbon::parse($inv->action_date);
        if (! $d->between($this->promoStart($promoCode), $this->promoEnd($promoCode))) {
            return 0.0;
        }

        $r = $inv->rate !== null ? (float) $inv->rate : self::DEFAULT_PKR_RATE;
        $eff = ($r > 1) ? $r : self::DEFAULT_PKR_RATE;

        return round((float) $inv->amount * $eff, 2);
    }

    /**
     * @return array<int, array{level:int,current:float,target:int,remaining:float,percent:float}>
     */
    public function teamLevelsSummary(User $user, string $promoCode, bool $allowCrossPromoTeam = true): array
    {
        $caps = $this->promos()[$promoCode]['level_caps'];
        $out = [];
        foreach ($caps as $level => $target) {
            $ids = $this->userIdsAtDepth($user, (int) $level);
            $current = $allowCrossPromoTeam
                ? $this->sumQualifyingPkrForUserIds($ids, null, $promoCode)
                : 0.0;
            $remaining = max(0, round($target - $current, 2));
            $percent = $target > 0 ? min(100.0, round(($current / $target) * 100, 1)) : 0.0;
            $out[] = [
                'level' => (int) $level,
                'current' => $current,
                'target' => (int) $target,
                'remaining' => $remaining,
                'percent' => $percent,
            ];
        }

        return $out;
    }

    /**
     * @return array<string, mixed>
     */
    public function summaryForUserByPromo(User $user, string $promoCode): array
    {
        $promo = $this->promos()[$promoCode];
        $personalCurrent = $this->sumQualifyingPkrForUserIds([$user->id], $promoCode);
        $personalTarget = (int) $promo['personal_target'];
        // Team sale should appear only for promos where user's own personal
        // deposit exists for that specific promo.
        $teamLevels = $this->teamLevelsSummary($user, $promoCode, $personalCurrent > 0);

        $teamCurrent = array_sum(array_column($teamLevels, 'current'));
        $teamTarget = array_sum(array_column($teamLevels, 'target'));
        $teamRemainingRaw = array_sum(array_column($teamLevels, 'remaining'));

        // ≤1 PKR rounding tolerance (USD × rate floating-point drift)
        $personalRemainingRaw = $personalTarget - $personalCurrent;

        $windowLabel = null;
        if ($this->isUserFacingPromoCode($promoCode)) {
            $windowLabel = $this->promoStart($promoCode)->format('j M Y')
                .' – '.$this->promoEnd($promoCode)->format('j M Y');
        }

        return [
            'code' => $promoCode,
            'title' => $promo['title'],
            'reward' => $promo['reward'],
            'promo_window' => $windowLabel,
            'personal' => [
                'current' => $personalCurrent,
                'target' => $personalTarget,
                'remaining' => $personalRemainingRaw <= 1 ? 0 : max(0, round($personalRemainingRaw, 2)),
                'percent' => $personalTarget > 0 ? min(100.0, round(($personalCurrent / $personalTarget) * 100, 1)) : 0.0,
            ],
            'levels' => $teamLevels,
            'team_current_total' => $teamCurrent,
            'team_target_total' => $teamTarget,
            'team_remaining_total' => $teamRemainingRaw <= 1 ? 0 : max(0, round($teamRemainingRaw, 2)),
        ];
    }

    /**
     * Each configured team level must meet its own cap (≤1 PKR tolerance per level).
     *
     * @param array<int, array{remaining: float}> $levels
     */
    private function areAllTeamLevelsComplete(array $levels): bool
    {
        if ($levels === []) {
            return false;
        }

        foreach ($levels as $level) {
            if (($level['remaining'] ?? PHP_FLOAT_MAX) > 1) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check whether a user has fully WON a specific promo.
     *
     * Win conditions (ALL must be true):
     *  1. Personal qualifying PKR >= personal_target
     *  2. Each team level's qualifying PKR >= that level's cap (L1, L2, L3, … separately)
     */
    public function isWon(User $user, string $promoCode): bool
    {
        if (! $this->isValidPromoCode($promoCode)) {
            return false;
        }

        $caps = $this->promos()[$promoCode]['level_caps'] ?? [];
        if ($caps === []) {
            return false;
        }

        $summary = $this->summaryForUserByPromo($user, $promoCode);

        // Allow ≤1 PKR rounding tolerance (floating-point USD×rate conversion)
        $personalDone = ($summary['personal']['target'] - $summary['personal']['current']) <= 1;

        return $personalDone && $this->areAllTeamLevelsComplete($summary['levels']);
    }

    /**
     * Return the promo code that is currently "active" for a user.
     *
     * States:
     *  - no promo ever  → locked=false, won=false, new_round=false
     *  - promo selected but NOT won yet → locked=true, won=false, new_round=false
     *  - promo won, admin re-assigned SAME promo (new round) → locked=true, won=true, new_round=true
     *  - promo won, no new assignment yet → locked=false, won=true, new_round=false
     *
     * @return array{locked: bool, promo_code: string|null, promo_title: string|null, won: bool, new_round: bool}
     */
    public function activePromoStatusForUser(User $user): array
    {
        $promos = $this->promos();

        // Collect all distinct promo codes used, oldest first
        $promoCodes = Investment::where('user_id', $user->id)
            ->whereNotNull('promo_code')
            ->orderBy('id', 'asc')
            ->pluck('promo_code')
            ->unique()
            ->values()
            ->all();

        // Step 1: find first promo that is NOT yet won → still locked
        $wonCodes = [];
        foreach ($promoCodes as $code) {
            if (! isset($promos[$code]) || ! $this->isPromoInDisplayWindow($code)) {
                continue;
            }
            if (! $this->isWon($user, $code)) {
                return [
                    'locked' => true,
                    'promo_code' => $code,
                    'promo_title' => $promos[$code]['title'],
                    'won' => false,
                    'new_round' => false,
                ];
            }
            $wonCodes[] = $code;
        }

        // Step 2: All previously seen promos are won.
        // Check if admin re-assigned a (previously won) promo → NEW ROUND
        // The most recent investment's promo_code tells us what is active now.
        $latestCode = Investment::where('user_id', $user->id)
            ->whereNotNull('promo_code')
            ->orderBy('id', 'desc')
            ->value('promo_code');

        if (
            $latestCode
            && $this->isPromoInDisplayWindow($latestCode)
            && isset($promos[$latestCode])
            && in_array($latestCode, $wonCodes, true)
        ) {
            // Admin re-assigned a previously won promo → new active round
            return [
                'locked' => true,
                'promo_code' => $latestCode,
                'promo_title' => $promos[$latestCode]['title'],
                'won' => true,   // previous round was won
                'new_round' => true,   // but a NEW round is now active
            ];
        }

        // Step 3: Truly all done, no new assignment
        return [
            'locked' => false,
            'promo_code' => null,
            'promo_title' => null,
            'won' => ! empty($wonCodes),
            'new_round' => false,
        ];
    }

    /**
     * @return array<string, array<string,mixed>>
     */
    public function summariesForUser(User $user): array
    {
        $summaries = [];
        foreach ($this->promoCodesForDisplay($user) as $code) {
            if (! $this->isPromoInDisplayWindow($code)) {
                continue;
            }
            $summaries[$code] = $this->summaryForUserByPromo($user, $code);
        }

        return $summaries;
    }

    /**
     * @return int[]
     */
    private function userIdsAtDepth(User $root, int $depth): array
    {
        if ($depth < 1 || $depth > 10) {
            return [];
        }

        $ids = [$root->id];
        for ($d = 0; $d < $depth; $d++) {
            $ids = User::whereIn('referral_id', $ids)->pluck('id')->all();
            if ($ids === []) {
                return [];
            }
        }

        return array_values(array_unique(array_map('intval', $ids)));
    }

    /**
     * @param int[] $userIds
     */
    private function sumQualifyingPkrForUserIds(array $userIds, ?string $promoCode, ?string $teamWindowPromoCode = null): float
    {
        if ($userIds === []) {
            return 0.0;
        }

        $sum = 0.0;
        $query = Investment::whereIn('user_id', $userIds)
            ->where('status', 'approved');

        if ($promoCode !== null) {
            // Personal deposit: strict promo_code match required
            $query->where('promo_code', $promoCode);
        }
        // Team sale: any approved real investment in the promo window counts (promo_code not required)

        $windowStart = $teamWindowPromoCode ? $this->promoStart($teamWindowPromoCode) : $this->start();
        $windowEnd = $teamWindowPromoCode ? $this->promoEnd($teamWindowPromoCode) : $this->end();

        $query
            ->select(['id', 'amount', 'rate', 'invest_type', 'status', 'promo_code', 'invest_plan', 'action_date', 'created_at'])
            ->chunkById(200, function ($chunk) use (&$sum, $promoCode, $windowStart, $windowEnd) {
                foreach ($chunk as $inv) {
                    if ($promoCode === null) {
                        $d = $inv->created_at ? Carbon::parse($inv->created_at) : Carbon::parse($inv->action_date);
                        if (! $d->between($windowStart, $windowEnd)) {
                            continue;
                        }
                        if (strtolower(trim((string) ($inv->invest_type ?? ''))) !== 'real') {
                            continue;
                        }
                        $r = $inv->rate !== null ? (float) $inv->rate : self::DEFAULT_PKR_RATE;
                        $eff = ($r > 1) ? $r : self::DEFAULT_PKR_RATE;
                        $sum += round((float) $inv->amount * $eff, 2);
                        continue;
                    }

                    $sum += $this->qualifyingPkr($inv, $promoCode);
                }
            });

        return round($sum, 2);
    }

    // -----------------------------------------------------------------------
    // NEW ROUND HELPERS
    // -----------------------------------------------------------------------

    /**
     * Find the investment ID at which the user FIRST satisfied the personal
     * deposit target for a promo (oldest-first walk).
     * All user investments with id > this value belong to the NEW round.
     *
     * Returns null if the personal target has not been reached yet.
     */
    public function findPersonalWinInvestmentId(User $user, string $promoCode): ?int
    {
        if (! $this->isValidPromoCode($promoCode)) {
            return null;
        }

        $personalTarget = (float) $this->promos()[$promoCode]['personal_target'];
        $cumulative = 0.0;

        $investments = Investment::where('user_id', $user->id)
            ->where('promo_code', $promoCode)
            ->where('status', 'approved')
            ->orderBy('id', 'asc')
            ->select(['id', 'amount', 'rate', 'invest_type', 'promo_code', 'status', 'created_at', 'action_date'])
            ->get();

        foreach ($investments as $inv) {
            $cumulative += $this->qualifyingPkr($inv, $promoCode);
            if ($cumulative >= $personalTarget) {
                return $inv->id;
            }
        }

        return null;
    }

    /**
     * Like sumQualifyingPkrForUserIds() but only counts investments
     * whose ID >= $fromInvestmentId.
     *
     * Using ID (not date) avoids the problem where admin saves all
     * investments with startOfDay() timestamps — meaning same-day
     * old and new investments share identical created_at values.
     *
     * @param int[] $userIds
     */
    private function sumQualifyingPkrFromInvestmentId(array $userIds, int $fromInvestmentId, string $promoCode): float
    {
        if ($userIds === []) {
            return 0.0;
        }

        $sum = 0.0;

        $windowStart = $this->promoStart($promoCode);
        $windowEnd = $this->promoEnd($promoCode);

        Investment::whereIn('user_id', $userIds)
            ->where('status', 'approved')
            ->where('id', '>=', $fromInvestmentId)          // ← ID-based cutoff
            ->select(['id', 'amount', 'rate', 'invest_type', 'status', 'promo_code', 'invest_plan', 'action_date', 'created_at'])
            ->chunkById(200, function ($chunk) use (&$sum, $windowStart, $windowEnd) {
                foreach ($chunk as $inv) {
                    $d = $inv->created_at
                        ? Carbon::parse($inv->created_at)
                        : Carbon::parse($inv->action_date);

                    if (! $d->between($windowStart, $windowEnd)) {
                        continue;
                    }
                    if (strtolower(trim((string) ($inv->invest_type ?? ''))) !== 'real') {
                        continue;
                    }

                    $r = $inv->rate !== null ? (float) $inv->rate : self::DEFAULT_PKR_RATE;
                    $eff = ($r > 1) ? $r : self::DEFAULT_PKR_RATE;
                    $sum += round((float) $inv->amount * $eff, 2);
                }
            });

        return round($sum, 2);
    }

    /**
     * Calculate a FRESH progress summary for a new promo round.
     *
     * Personal  → only investments with id > winInvestmentId
     * Team      → only investments with id >= firstNewRoundPersonalInvestmentId
     *
     * Using IDs (not dates) correctly handles the case where admin saves
     * all investments with startOfDay() timestamps on the same calendar day.
     *
     * @return array<string, mixed>|null
     */
    public function newRoundSummaryForUser(User $user, string $promoCode): ?array
    {
        if (! $this->isPromoInDisplayWindow($promoCode)) {
            return null;
        }

        $winInvId = $this->findPersonalWinInvestmentId($user, $promoCode);
        if ($winInvId === null) {
            return null;
        }

        $promo = $this->promos()[$promoCode];

        // Personal investments that belong to the new round (id > win point)
        $newPersonalInvs = Investment::where('user_id', $user->id)
            ->where('promo_code', $promoCode)
            ->where('id', '>', $winInvId)
            ->where('status', 'approved')
            ->orderBy('id', 'asc')
            ->select(['id', 'amount', 'rate', 'invest_type', 'promo_code', 'status', 'created_at', 'action_date'])
            ->get();

        if ($newPersonalInvs->isEmpty()) {
            return null;
        }

        // The ID of the FIRST new-round personal investment.
        // Team investments with id >= this value are counted for the new round.
        $newRoundTriggerId = $newPersonalInvs->first()->id;

        // Fresh personal total
        $personalCurrent = 0.0;
        foreach ($newPersonalInvs as $inv) {
            $personalCurrent += $this->qualifyingPkr($inv, $promoCode);
        }

        $personalTarget = (int) $promo['personal_target'];
        $personalRemaining = max(0, round($personalTarget - $personalCurrent, 2));
        $personalPercent = $personalTarget > 0
            ? min(100.0, round(($personalCurrent / $personalTarget) * 100, 1))
            : 0.0;

        // Fresh team levels — use ID-based filter so same-day old investments are excluded
        $caps = $promo['level_caps'];
        $levels = [];

        foreach ($caps as $level => $target) {
            $ids = $this->userIdsAtDepth($user, (int) $level);
            $current = $this->sumQualifyingPkrFromInvestmentId($ids, $newRoundTriggerId, $promoCode);

            $remaining = max(0, round($target - $current, 2));
            $percent = $target > 0
                ? min(100.0, round(($current / $target) * 100, 1))
                : 0.0;

            $levels[] = [
                'level' => (int) $level,
                'current' => $current,
                'target' => (int) $target,
                'remaining' => $remaining,
                'percent' => $percent,
            ];
        }

        $teamCurrent = array_sum(array_column($levels, 'current'));
        $teamTarget = array_sum(array_column($levels, 'target'));
        $teamRemainingRaw = array_sum(array_column($levels, 'remaining'));
        $teamRemaining = $teamRemainingRaw <= 1 ? 0 : max(0, round($teamRemainingRaw, 2));

        // Display date = date of the first new-round investment
        $firstInv = $newPersonalInvs->first();
        $startDate = ($firstInv->created_at ?? $firstInv->action_date)
            ? Carbon::parse($firstInv->created_at ?? $firstInv->action_date)->toDateString()
            : now()->toDateString();

        $windowLabel = $this->isUserFacingPromoCode($promoCode)
            ? $this->promoStart($promoCode)->format('j M Y').' – '.$this->promoEnd($promoCode)->format('j M Y')
            : null;

        return [
            'code' => $promoCode,
            'title' => $promo['title'],
            'reward' => $promo['reward'],
            'promo_window' => $windowLabel,
            'new_round_start' => $startDate,
            'personal' => [
                'current' => $personalCurrent,
                'target' => $personalTarget,
                'remaining' => $personalRemaining,
                'percent' => $personalPercent,
            ],
            'levels' => $levels,
            'team_current_total' => $teamCurrent,
            'team_target_total' => $teamTarget,
            'team_remaining_total' => $teamRemaining,
        ];
    }
}
