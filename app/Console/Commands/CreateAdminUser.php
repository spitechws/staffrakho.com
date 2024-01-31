<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create-admin-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Admin User';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Role::truncate();

        $adminRole = Role::where('name','admin')->first();
        if(empty($adminRole->name)){
            $adminRole = Role::create(['name' => 'admin']);
        }
        $name = $this->ask("Enter Name :");
        $email = $this->ask("Enter Email :");
        $password = $this->ask("Enter Password :");
        $mobile = $this->ask("Enter Mobile :");
        $user = User::where('email',$email)->orWhere('mobile',$mobile)->first();
        if(empty($user->email)){
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'mobile' => $mobile,
                'user_type' => User::USER_TYPE_ADMIN,
                'status' => '1',
                'password' => bcrypt($password),
                'email_verified_at' => NOW(),
            ]);
            $user->roles()->attach($adminRole);
            $this->info("User created successfully");
        }else{
            $this->error("This email id $email or mobile number $mobile is already registered. Try again.");
        }

    }
}
