<?php

namespace App\Jobs;

use App\Services\AutoTaskApprove;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RunAutoTaskJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        //
    }

    public function handle()
    {
        $service = new AutoTaskApprove();

        try {
            $service->run();
            Log::info('AutoTaskApprove Job executed successfully at ' . now());
        } catch (\Exception $e) {
            Log::error('AutoTaskApprove Job failed: ' . $e->getMessage());
        }
    }
}
