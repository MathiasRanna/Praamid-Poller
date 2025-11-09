<?php

namespace App\Console\Commands;

use App\Services\FerryPollingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class PollFerryAvailability extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ferry:poll';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Poll ferry availability for all active requests and notify users when tickets become available';

    protected $ferryPollingService;

    public function __construct(FerryPollingService $ferryPollingService)
    {
        parent::__construct();
        $this->ferryPollingService = $ferryPollingService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting ferry availability polling...');
        
        try {
            $this->ferryPollingService->pollAllActiveRequests();
            $this->info('Successfully polled all active ferry requests');
        } catch (\Exception $e) {
            $this->error('Error during ferry polling: ' . $e->getMessage());
            Log::error('Ferry polling command failed: ' . $e->getMessage());
        }
        
        $this->info('Ferry polling completed.');
    }

}
