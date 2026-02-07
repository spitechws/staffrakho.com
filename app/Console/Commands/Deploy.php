<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class Deploy extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deploy';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deploy the application with migrations, seeders, and cache clearing.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tasks = [
            'Running migrations' => fn () => Artisan::call('migrate', [], $this->getOutput()),
            'Seeding Module'     => fn () => Artisan::call('db:seed', ['--class' => 'DatabaseSeeder'], $this->getOutput()),
            'Clearing cache' => fn () => Artisan::call('app:clear', [], $this->getOutput()),
        ];

        // Create a progress bar
        $progressBar = $this->output->createProgressBar(count($tasks));
        $progressBar->start();

        foreach ($tasks as $message => $task) {
            $this->line("\n🔹 $message...");
            $task(); // Execute the command
            $progressBar->advance(); // Move progress bar forward
        }

        $progressBar->finish(); // Finish the progress bar

        $this->newLine(2);
        $this->info('Deployment completed successfully!');
    }
}
