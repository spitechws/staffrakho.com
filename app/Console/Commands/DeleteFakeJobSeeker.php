<?php

namespace App\Console\Commands;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class DeleteFakeJobSeeker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-fake-jobseeker';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete all job seekers whose profile is empty';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::where('user_type', USER_TYPE_SEEKER)->get();
        $count=0;
        foreach($users as $user){
            $profile = Profile::where('user_id',$user->id)->first();
            if(empty($profile)){
                $user->delete();
                $count++;
            }
        }
        $this->info('Fake job seekers are deleted succcessfully. Count='. $count);
    }
}
