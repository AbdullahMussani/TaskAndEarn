<?php

namespace App\Services;

use App\Models\Investment;
use App\Models\User;
use Carbon\Carbon;

class IphonePromoCampaignService
{
    private const DEFAULT_PKR_RATE = 270;

    /** Sales counting window (flyer). */
    public function countStart(): Carbon
    {
        return Carbon::create(2026, 4, 3)->startOfDay();
    }

    public function countEnd(): Carbon
    {
        return Carbon::create(2026, 4, 17)->endOfDay();
    }

    public function personalTargetPkr(): int
    {
        return 200_000;
    }

    /**
     * @return array<int, int> level => cap PKR
     */
    public function levelCapsPkr(): array
    {
        return [
            1 => 900_000,
            2 => 150_000,
            3 => 150_000,
            4 => 150_000,
            5 => 150_000,
        ];
    }

    public function teamStructureTargetPkr(): int
    {
        return array_sum($this->levelCapsPkr());
    }

    public function qualifyingPkr(Investment $inv): float
    {
        if (strtolower(trim((string) ($inv->invest_type ?? ''))) !== 'real') {
            return 0.0;
        }
        if ($inv->status !== 'approved') {
            return 0.0;
        }
        if (($inv->detail ?? null) === 'cashback') {
            return 0.0;
        }

        $d = $inv->action_date ? Carbon::parse($inv->action_date) : Carbon::parse($inv->created_at);
        if (! $d->between($this->countStart(), $this->countEnd())) {
            return 0.0;
        }

        $r = $inv->rate !== null ? (float) $inv->rate : self::DEFAULT_PKR_RATE;
        $eff = ($r > 1) ? $r : self::DEFAULT_PKR_RATE;

        return round((float) $inv->amount * $eff, 2);
    }

    /**
     * @return array{current: float, target: int, percent: float}
     */
    public function personalSummary(User $user): array
    {
        $target = $this->personalTargetPkr();
        $current = $this->sumQualifyingPkrForUserIds([$user->id]);
        $percent = $target > 0 ? min(100.0, round($current / $target * 100, 1)) : 0.0;

        return [
            'current' => $current,
            'target' => $target,
            'percent' => $percent,
        ];
    }

    /**
     * @return array<int, array{level: int, current: float, cap: int, percent: float, capped: float}>
     */
    public function teamLevelsSummary(User $user): array
    {
        $caps = $this->levelCapsPkr();
        $out = [];
        foreach ($caps as $level => $cap) {
            $ids = $this->userIdsAtDepth($user, $level);
            $raw = $this->sumQualifyingPkrForUserIds($ids);
            $capped = min($raw, $cap);
            $percent = $cap > 0 ? min(100.0, round($raw / $cap * 100, 1)) : 0.0;
            $out[] = [
                'level' => $level,
                'current' => $raw,
                'cap' => $cap,
                'percent' => $percent,
                'capped' => $capped,
            ];
        }

        return $out;
    }

    /**
     * @return array{
     *   personal: array,
     *   levels: array,
     *   team_raw_total: float,
     *   team_capped_total: float,
     *   team_structure_target: int
     * }
     */
    public function summarizeForUser(User $user): array
    {
        $personal = $this->personalSummary($user);
        $levels = $this->teamLevelsSummary($user);
        $teamRaw = array_sum(array_column($levels, 'current'));
        $teamCapped = array_sum(array_column($levels, 'capped'));

        return [
            'personal' => $personal,
            'levels' => $levels,
            'team_raw_total' => $teamRaw,
            'team_capped_total' => $teamCapped,
            'team_structure_target' => $this->teamStructureTargetPkr(),
        ];
    }

    /**
     * @return int[]
     */
    private function userIdsAtDepth(User $root, int $depth): array
    {
        if ($depth < 1) {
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
     * @param  int[]  $userIds
     */
    private function sumQualifyingPkrForUserIds(array $userIds): float
    {
        if ($userIds === []) {
            return 0.0;
        }
        $sum = 0.0;
        Investment::whereIn('user_id', $userIds)
            ->where('status', 'approved')
            ->select(['id', 'user_id', 'amount', 'rate', 'invest_type', 'status', 'detail', 'action_date', 'created_at'])
            ->chunkById(200, function ($chunk) use (&$sum) {
                foreach ($chunk as $inv) {
                    $sum += $this->qualifyingPkr($inv);
                }
            });

        return round($sum, 2);
    }
}
