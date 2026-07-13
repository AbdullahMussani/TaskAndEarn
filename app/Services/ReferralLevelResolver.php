<?php

namespace App\Services;

use App\Models\Referral;

class ReferralLevelResolver
{
    protected array $immediateParentCache = [];

    // ✅ ADD: Method to clear cache
    public function clearCache(): void
    {
        $this->immediateParentCache = [];
    }

    protected function getImmediateParent(int $childId): ?int
    {
        if (isset($this->immediateParentCache[$childId])) {
            return $this->immediateParentCache[$childId];
        }

        $parents = Referral::where('child_id', $childId)
            ->pluck('parent_id')
            ->unique()
            ->values()
            ->toArray();

        if (empty($parents)) {
            return $this->immediateParentCache[$childId] = null;
        }

        if (count($parents) === 1) {
            return $this->immediateParentCache[$childId] = (int)$parents[0];
        }

        $pairs = Referral::whereIn('parent_id', $parents)
            ->whereIn('child_id', $parents)
            ->get(['parent_id', 'child_id']);

        $isAncestor = [];
        foreach ($pairs as $p) {
            $isAncestor[(int)$p->parent_id] = true;
        }

        foreach ($parents as $p) {
            if (!isset($isAncestor[(int)$p])) {
                return $this->immediateParentCache[$childId] = (int)$p;
            }
        }

        return $this->immediateParentCache[$childId] = (int)$parents[0];
    }

    public function immediateParentOf(int $childId): ?int
    {
        return $this->getImmediateParent($childId);
    }

    public function buildLevelMap(int $rootUserId, int $maxLevel = 10): array
    {
        $levelMap = [];
        $currentParents = [$rootUserId];

        for ($lvl = 1; $lvl <= $maxLevel; $lvl++) {

            if (empty($currentParents)) break;

            $candidateChildren = Referral::whereIn('parent_id', $currentParents)
                ->pluck('child_id')
                ->unique()
                ->toArray();

            if (empty($candidateChildren)) break;

            $nextParents = [];

            foreach ($candidateChildren as $childId) {

                if (isset($levelMap[$childId])) continue;

                $immediateParent = $this->getImmediateParent($childId);

                if ($immediateParent && in_array($immediateParent, $currentParents)) {
                    $levelMap[$childId] = $lvl;
                    $nextParents[] = $childId;
                }
            }

            $currentParents = array_values(array_unique($nextParents));
        }

        return $levelMap;
    }
}