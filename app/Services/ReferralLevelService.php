<?php

namespace App\Services;

use App\Models\Referral;

class ReferralLevelService
{
    /**
     * Build exact level map (child_id => level)
     * SAME logic as referralsAjax
     */
    public function buildLevelMap(int $rootUserId, int $maxLevel = 10): array
    {
        $levelMap = [];
        $currentParents = [$rootUserId];

        // cache immediate parents
        $immediateParentCache = [];

        $getImmediateParent = function ($childId) use (&$immediateParentCache) {

            if (isset($immediateParentCache[$childId])) {
                return $immediateParentCache[$childId];
            }

            $parents = Referral::where('child_id', $childId)
                ->pluck('parent_id')
                ->unique()
                ->values()
                ->toArray();

            if (empty($parents)) {
                return $immediateParentCache[$childId] = null;
            }

            if (count($parents) === 1) {
                return $immediateParentCache[$childId] = (int)$parents[0];
            }

            // find true immediate parent
            $pairs = Referral::whereIn('parent_id', $parents)
                ->whereIn('child_id', $parents)
                ->get(['parent_id', 'child_id']);

            $isAncestor = [];
            foreach ($pairs as $p) {
                $isAncestor[(int)$p->parent_id] = true;
            }

            foreach ($parents as $p) {
                if (!isset($isAncestor[(int)$p])) {
                    return $immediateParentCache[$childId] = (int)$p;
                }
            }

            return $immediateParentCache[$childId] = (int)$parents[0];
        };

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

                $immediateParent = $getImmediateParent($childId);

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
