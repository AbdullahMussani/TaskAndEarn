<?php
namespace App\Http\Middleware;
use Closure;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Services\DailyProfitService;
use App\Services\AutoTaskApproveService;
class RunDailyProfitService
{
    public function handle($request, Closure $next)
    {
        // ⚠️ These services are heavy (multiple DB loops/queries).
        // Avoid running them inside admin UI requests to prevent slow pages/forms.
        if ($request->is('admin/*')) {
            return $next($request);
        }

        $now = Carbon::now(config('app.timezone', 'Asia/Karachi'));
        Log::info('================ MIDDLEWARE HIT ================');
        Log::info('URL: ' . $request->fullUrl());
        Log::info('Method: ' . $request->method());
        Log::info('Time now: ' . $now->toDateTimeString() . ' | TZ: ' . config('app.timezone'));
        Log::info('Hour: ' . $now->hour . ' | Minute: ' . $now->minute);
        // ===============================
        // PROFIT SERVICE (daily after 10:00 AM)
        // ===============================
        if ($now->hour >= 10) {
            Log::info('[PROFIT] Time condition PASSED (>=10)');

            $completedKey = 'daily_profit_completed_' . $now->toDateString();

            if (cache()->get($completedKey)) {
                Log::info('[PROFIT] Already completed for today, skipping');
            } else {
                // Run at most once every 2 minutes to avoid duplicate heavy execution.
                $bucket = $now->copy()->second(0)->minute((int) (floor($now->minute / 2) * 2))->format('Y-m-d_H-i');
                $profitLockKey = 'daily_profit_batch_lock_' . $bucket;
                $profitLockUntil = $now->copy()->addMinutes(2);
                $profitCacheAdd = cache()->add($profitLockKey, true, $profitLockUntil);

                Log::info('[PROFIT] Batch lock key: ' . $profitLockKey);
                Log::info('[PROFIT] Batch lock add: ' . ($profitCacheAdd ? 'TRUE (will run service)' : 'FALSE (already ran this bucket)'));
                Log::info('[PROFIT] Batch lock expires at: ' . $profitLockUntil->toDateTimeString());

                if ($profitCacheAdd) {
                    Log::info('[PROFIT] Calling DailyProfitService::run() batch ...');
                    try {
                        app(DailyProfitService::class)->run();
                        Log::info('[PROFIT] DailyProfitService::run() batch FINISHED');
                    } catch (\Throwable $e) {
                        Log::error('[PROFIT] DailyProfitService::run() ERROR :x: ' . $e->getMessage());
                    }
                }
            }
        } else {
            Log::info('[PROFIT] Time condition FAILED (<10), skipping');
        }
        // ===============================
        // AUTO TASK APPROVE (every 30 minutes)
        // ===============================
        $bucketMinute = (int) (floor($now->minute / 30) * 30); // 0 or 30
        $bucket = $now->copy()->setTime($now->hour, $bucketMinute, 0)->format('Y-m-d_H-i');
        $taskKey = 'auto_task_approve_bucket_' . $bucket;
        $taskLock = $now->copy()->addMinutes(30);
        $taskCacheAdd = cache()->add($taskKey, true, $taskLock);
        Log::info('[TASK] Bucket: ' . $bucket);
        Log::info('[TASK] Cache key: ' . $taskKey);
        Log::info('[TASK] Cache add: ' . ($taskCacheAdd ? 'TRUE (will run service)' : 'FALSE (already ran this bucket)'));
        Log::info('[TASK] Cache expires at: ' . $taskLock->toDateTimeString());
        if ($taskCacheAdd) {
            Log::info('[TASK] Calling AutoTaskApproveService::run() ...');
            try {
                app(AutoTaskApproveService::class)->run();
                Log::info('[TASK] AutoTaskApproveService::run() FINISHED :white_tick:');
            } catch (\Throwable $e) {
                Log::error('[TASK] AutoTaskApproveService::run() ERROR :x: ' . $e->getMessage());
            }
        }
        Log::info('================ END MIDDLEWARE ================');
        return $next($request);
    }
}