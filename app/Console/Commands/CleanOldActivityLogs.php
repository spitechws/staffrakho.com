<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CleanOldActivityLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'activity-logs:clean';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove activity logs older than 15 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cutoffDate = Carbon::now()->subDays(15);
        
        $deletedCount = ActivityLog::where('created_at', '<', $cutoffDate)->delete();
        
        $this->info("Deleted {$deletedCount} activity log(s) older than 15 days.");
        
        return Command::SUCCESS;
    }
}
