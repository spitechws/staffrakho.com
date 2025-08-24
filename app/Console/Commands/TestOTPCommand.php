<?php

namespace App\Console\Commands;

use App\Models\Otp;
use Illuminate\Console\Command;

// Import constants
require_once base_path('constants.php');

class TestOTPCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:otp {mobile_email : Mobile number or email id to test OTP}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test OTP generation and verification for job seeker registration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $mobile_email = $this->argument('mobile_email');

        $otp = Otp::generateOTP(USER_TYPE_SEEKER, $mobile_email);
        $message = '';
        if (filter_var($mobile_email, FILTER_VALIDATE_EMAIL)) {
            $message = 'OTP successfully sent to your email id :' . $mobile_email;
        } else {
            $result = sendOtpSms($mobile_email, $otp);
            
            if (isset($result['error'])) {
                $this->error('SMS sending failed: ' . $result['error']);
                return Command::FAILURE;
            }
            
            $this->info('SMS API Response: ' . json_encode($result));
            $message = 'OTP successfully sent to your mobile number :' . $mobile_email;
        }
        $this->info($message);
        return Command::SUCCESS;
    }
}
