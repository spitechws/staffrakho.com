<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\User;
use Illuminate\Console\Command;

class SendExistingUsersToAPI extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:send-to-api 
                            {--type= : Filter by user type (seeker, employer, admin)}
                            {--dry-run : Run without actually sending data to API}
                            {--limit= : Limit number of users to process}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send existing users registration data to external API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userType = $this->option('type');
        $dryRun = $this->option('dry-run');
        $limit = $this->option('limit');

        // Build query
        $query = User::query();
        
        if ($userType) {
            $validTypes = [USER_TYPE_SEEKER, USER_TYPE_EMPLOYER, USER_TYPE_ADMIN];
            if (!in_array($userType, $validTypes)) {
                $this->error("Invalid user type. Valid types are: " . implode(', ', $validTypes));
                return Command::FAILURE;
            }
            $query->where('user_type', $userType);
        } else {
            // Exclude admin users by default
            $query->whereIn('user_type', [USER_TYPE_SEEKER, USER_TYPE_EMPLOYER]);
        }

        if ($limit) {
            $query->limit((int)$limit);
        }

        $users = $query->get();
        $totalUsers = $users->count();

        if ($totalUsers === 0) {
            $this->info('No users found to send.');
            return Command::SUCCESS;
        }

        if ($dryRun) {
            $this->info("DRY RUN MODE - No data will be sent to API");
            $this->info("Found {$totalUsers} user(s) to process");
            $this->newLine();
        } else {
            $this->info("Processing {$totalUsers} user(s)...");
            $this->newLine();
        }

        $successCount = 0;
        $failedCount = 0;
        $skippedCount = 0;

        $bar = $this->output->createProgressBar($totalUsers);
        $bar->start();

        foreach ($users as $user) {
            // Skip if mobile is empty
            if (empty($user->mobile)) {
                $skippedCount++;
                $bar->advance();
                continue;
            }

            if ($dryRun) {
                $this->line("Would send: {$user->name} ({$user->mobile}) - {$user->user_type}");
                $successCount++;
            } else {
                // Prepare remark based on user type
                $remark = ucfirst($user->user_type) . ' user from staffrakho.com';
                
                if ($user->user_type == USER_TYPE_EMPLOYER) {
                    $company = Company::where('user_id', $user->id)->first();
                    if ($company) {
                        $remark .= ' - Company: ' . $company->cname;
                    }
                }

                // Send to API
                $result = sendUserRegistrationToAPI(
                    $user->name,
                    $user->mobile,
                    $user->email,
                    $remark
                );

                if ($result['success']) {
                    $successCount++;
                } else {
                    $failedCount++;
                    $this->newLine();
                    $this->warn("Failed to send user ID {$user->id} ({$user->name}): {$result['message']}");
                }
            }

            $bar->advance();
            
            // Small delay to avoid overwhelming the API
            if (!$dryRun) {
                usleep(200000); // 0.2 seconds delay
            }
        }

        $bar->finish();
        $this->newLine(2);

        // Summary
        $this->info('=== Summary ===');
        $this->info("Total users processed: {$totalUsers}");
        $this->info("Successfully sent: {$successCount}");
        
        if ($failedCount > 0) {
            $this->error("Failed: {$failedCount}");
        }
        
        if ($skippedCount > 0) {
            $this->warn("Skipped (no mobile): {$skippedCount}");
        }

        return Command::SUCCESS;
    }
}
