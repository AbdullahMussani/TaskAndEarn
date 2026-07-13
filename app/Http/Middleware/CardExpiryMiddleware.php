<?php

namespace App\Http\Middleware;

use Closure;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\PurchaseCard;
use App\Models\Plan;
use App\Models\User;
use App\Services\UserEarningCapService;

class CardExpiryMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!auth()->check()) {
            return $next($request);
        }

        // ✅ IMPORTANT: DB model instance (fixes "undefined method save" IDE warning too)
        $user = User::find(auth()->id());
        if (!$user) {
            return $next($request);
        }

        // 3x/2x investment cap — always check (not cached); expires plans when Earned >= cap.
        UserEarningCapService::enforceEarningCap((int) $user->id);

        // ✅ daily once check (per user)
        $cacheKey = "card_expiry_checked_user_{$user->id}_" . now()->toDateString();

        if (Cache::has($cacheKey)) {
            Log::info('[CardExpiry] SKIP (cached)', [
                'user_id' => $user->id,
                'username' => $user->username ?? null,
                'plan' => $user->plan,
                'path' => $request->path(),
            ]);
            return $next($request);
        }

        Cache::put($cacheKey, true, now()->addHours(24));

        Log::info('[CardExpiry] RUN start', [
            'user_id' => $user->id,
            'username' => $user->username ?? null,
            'plan' => $user->plan,
            'path' => $request->path(),
            'now' => now()->toDateTimeString(),
        ]);

        try {

            /*
            |--------------------------------------------------------------------------
            | ✅ DEBUG LOG: ALL APPROVED CARDS REPORT (FULL WEEK COUNT)
            |--------------------------------------------------------------------------
            */
            $now = now();

            $approvedCards = PurchaseCard::where('user_id', $user->id)
                ->where('status', 'approved')
                ->orderByDesc('action_date')
                ->limit(50)
                ->get();

            $cardsReport = [];

            foreach ($approvedCards as $c) {

                $base = $c->action_date ?? $c->updated_at ?? $c->created_at;

                if (!empty($c->card_expired_at)) {
                    $expiry = Carbon::parse($c->card_expired_at);
                    $daysAdded = null;
                    $rule = 'DB(card_expired_at)';
                } else {
                    // ✅ FULL WEEK rule:
                    // plan_id 25–29 => 360 days (weekend included)
                    // otherwise => plan.expire days (weekend included)
                    if ((int) $c->plan_id >= 25 && (int) $c->plan_id <= 29) {
                        $daysAdded = 360;
                        $rule = '25-29 => 360 days';
                    } else {
                        $plan = Plan::find($c->plan_id);
                        $daysAdded = (int) ($plan->expire ?? 30);
                        $rule = 'plan.expire => days';
                    }

                    $expiry = Carbon::parse($base)->addDays($daysAdded);
                }

                $daysLeftDays = $now->diffInDays($expiry, false);
                $isExpired = $now->greaterThanOrEqualTo($expiry);

                $cardsReport[] = [
                    'card_id' => $c->id,
                    'plan_id' => $c->plan_id,
                    'base_date_used' => (string) $base,
                    'rule' => $rule,
                    'days_added' => $daysAdded,
                    'expire_at' => $expiry->toDateTimeString(),
                    'days_left_days' => $daysLeftDays,
                    'expired' => $isExpired ? 1 : 0,
                ];
            }

            Log::info('[CardExpiry] ALL APPROVED CARDS REPORT', [
                'user_id' => $user->id,
                'username' => $user->username ?? null,
                'now' => $now->toDateTimeString(),
                'approved_cards_count_logged' => count($cardsReport),
                'cards' => $cardsReport,
            ]);

            /*
            |--------------------------------------------------------------------------
            | ✅ MAIN EXPIRY LOGIC (only latest approved card)
            |--------------------------------------------------------------------------
            */

            // ✅ Find latest approved card (prefer user->plan match)
            $card = null;

            if (!empty($user->plan) && (int) $user->plan > 0) {
                $card = PurchaseCard::where('user_id', $user->id)
                    ->where('status', 'approved')
                    ->where('plan_id', (int) $user->plan)
                    ->orderByDesc('action_date')
                    ->first();
            }

            if (!$card) {
                $card = PurchaseCard::where('user_id', $user->id)
                    ->where('status', 'approved')
                    ->where('plan_id', '>', 0)
                    ->orderByDesc('action_date')
                    ->first();
            }

            if (!$card) {
                Log::info('[CardExpiry] STOP (no approved card found)', [
                    'user_id' => $user->id,
                    'user_plan' => $user->plan,
                ]);
                return $next($request);
            }

            Log::info('[CardExpiry] Latest approved card selected for expiry check', [
                'user_id' => $user->id,
                'card_id' => $card->id,
                'plan_id' => $card->plan_id,
                'action_date' => $card->action_date,
                'card_expired_at' => $card->card_expired_at,
            ]);

            // ✅ If expiry null => set expiry based on FULL WEEK rule
            if (empty($card->card_expired_at)) {

                $base = $card->action_date ?? $card->updated_at ?? $card->created_at;

                if ((int) $card->plan_id >= 25 && (int) $card->plan_id <= 29) {
                    $daysToAdd = 360;
                    $expireColumn = null;
                    $rule = '25-29 => 360 days';
                } else {
                    $plan = Plan::find($card->plan_id);
                    $expireColumn = $plan->expire ?? 30;
                    $daysToAdd = (int) $expireColumn; // ✅ full days
                    $rule = 'plan.expire => days';
                }

                $card->card_expired_at = Carbon::parse($base)->addDays($daysToAdd);
                $card->save();

                Log::info('[CardExpiry] card_expired_at was NULL, set now (DAYS)', [
                    'user_id' => $user->id,
                    'card_id' => $card->id,
                    'plan_id' => $card->plan_id,
                    'base_date_used' => (string) $base,
                    'expire_column' => $expireColumn,
                    'days_added' => $daysToAdd,
                    'rule' => $rule,
                    'new_card_expired_at' => (string) $card->card_expired_at,
                ]);
            }

            $expireAt = Carbon::parse($card->card_expired_at);

            // ✅ Expire if now >= expireAt
            if (now()->greaterThanOrEqualTo($expireAt)) {

                Log::warning('[CardExpiry] EXPIRED! Expiring card + setting user plan 0 (if matches)', [
                    'user_id' => $user->id,
                    'card_id' => $card->id,
                    'card_plan_id' => $card->plan_id,
                    'user_plan_before' => $user->plan,
                    'expire_at' => $expireAt->toDateTimeString(),
                    'now' => now()->toDateTimeString(),
                ]);

                $card->status = 'expire';
                $card->save();

                // ✅ set user plan = 0 only if same plan is active on user
                if ((int) $user->plan === (int) $card->plan_id) {
                    $user->plan = 0;
                    $user->save();
                }

                Log::info('[CardExpiry] DONE expired update', [
                    'user_id' => $user->id,
                    'card_id' => $card->id,
                    'user_plan_after' => $user->plan,
                    'card_status_after' => $card->status,
                ]);
            } else {
                Log::info('[CardExpiry] OK not expired yet', [
                    'user_id' => $user->id,
                    'card_id' => $card->id,
                    'expire_at' => $expireAt->toDateTimeString(),
                    'now' => now()->toDateTimeString(),
                    'days_left_days' => now()->diffInDays($expireAt, false),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('[CardExpiry] ERROR', [
                'user_id' => $user->id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        }

        return $next($request);
    }
}
