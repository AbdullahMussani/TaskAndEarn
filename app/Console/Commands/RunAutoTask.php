<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AutoTaskApprove;
class RunAutoTask extends Command
{
    protected $signature = 'auto:task';
    protected $description = 'Run Auto Task Approve';

    protected $service;
    public function __construct(AutoTaskApprove $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    public function handle()
    {
        $this->info('Starting AutoTaskApprove service...');
    
        while (true) {
            $this->info('Running AutoTaskApprove at ' . now());
            $this->service->run();
    
            // Sleep for 2 minutes (120 seconds)
            $this->info('Sleeping for 120 second...');
            sleep(120); // 2 minutes
        }
    }
    
}
