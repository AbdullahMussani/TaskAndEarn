<?php
namespace App\Services;
use App\Models\User;
use App\Models\Task;
use App\Models\TaskView;
use App\Models\PurchaseCard;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
class AutoTaskApproveService
{
    public function run(): void
    {
        try {
            TaskView::where('status', 'proccess')
                ->orderBy('id', 'ASC')
                ->take(1000)
                ->chunk(500, function ($tasks) {
                    foreach ($tasks as $task) {
                        // :white_tick: Approve task
                        $task->status = 'approved';
                        $task->save();
                        // :white_tick: Update task stats
                        $ptc = Task::find($task->task_id);
                        if ($ptc) {
                            $ptc->increment('showed');
                            $ptc->decrement('remain');
                        }
                        // :white_tick: User earnings
                        $amount = $task->amount;
                        $user = User::find($task->user_id);
                        if (!$user) {
                            continue;
                        }
                        $user->balance += $amount;
                        $user->total_earning += $amount;
                        $user->total_task_earning += $amount;
                        $user->save();
                        // :white_tick: Expiry logic (same as cron)
                        $this->expiryCheck($user);
                    }
                });
            Log::info('AutoTaskApproveService executed at ' . now());
        } catch (\Exception $ex) {
            Log::error('AutoTaskApproveService failed: ' . $ex->getMessage());
        }
    }
    // :arrow_down: SAME expiryCheck logic (unchanged)
    protected function expiryCheck($user): void
    {
        $cards = PurchaseCard::where('user_id', $user->id)->orderBy('id', 'asc')->get();
        $firstCard = $cards->first();
        if (!$firstCard) return;
        $freeEarnings = TaskView::where('user_id', $user->id)
            ->where('created_at', '<', $firstCard->created_at)
            ->sum('amount');
        foreach ($cards as $card) {
            if ($card->status === 'expire') continue;
            $totalTaskEarning = ($freeEarnings >= 5)
                ? $user->total_task_earning - 5
                : $user->total_task_earning;
            $cardDate = Carbon::parse($card->created_at);
            $cutoffDate = Carbon::create(2025, 5, 16);
            if ($cardDate->lt($cutoffDate)) {
                // old cards → 3x
                $earningLimit = $card->amount * 3;
            } else {
                // new cards
                $earningLimit = ($card->plan_id == 1)
                    ? $card->amount * 3
                    : $card->amount * 2;
            }
            if ($totalTaskEarning >= $earningLimit) {
                $card->status = 'expire';
                $card->card_expired_at = now();
                $card->tp_bonus_given = false;
                $card->save();
                $user->total_task_earning -= $earningLimit;
                $user->save();
            }
        }
    }
}