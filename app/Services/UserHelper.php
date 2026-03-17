<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Otp;
use App\Models\Profile;
use App\Models\User;
use App\Services\CompanyHelper;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserHelper
{
    private const ALREADY_USED_MESSAGE = ' is already used';

    public static function findUserByTypeAndUsername($userType, $username)
    {
        return User::where('user_type', $userType)
            ->where(function ($query) use ($username) {
                $query->where('mobile', $username)
                    ->orWhere('email', $username);
            })
            ->first();
    }

    /**
     * Find a user (employer or seeker) by mobile number only
     */
    public static function findUserByMobile(string $mobile): ?User
    {
        return User::whereIn('user_type', API_USER_TYPE)
            ->where('mobile', $mobile)
            ->first();
    }

    public static function checkUserExist($userType, $username)
    {
        return !is_null(self::findUserByTypeAndUsername($userType, $username));
    }

    public static function getApiUser($userType, $username)
    {
        return self::findUserByTypeAndUsername($userType, $username);
    }

    /**
     * Validate job seeker registration data
     */
    public static function validateJobSeekerRegistrationData(Request $request): array
    {
        $request->validate([
            'name' => VALIDATE_NAME,
            'mobile' => VALIDATE_MOBILE,
            'password' => VALIDATE_PASSWORD,
            'gender' => Rule::in(array_keys(GENDER_ARRAY))
        ]);

        return [];
    }

    /**
     * Check if job seeker user already exists
     */
    public static function checkJobSeekerExistence(Request $request): array
    {
        $errors = [];

        // Check user existence by mobile
        $result = UserHelper::checkUserExist(USER_TYPE_SEEKER, $request->mobile);
        if ($result) {
            $errors[] = 'This mobile number: ' . $request->mobile . self::ALREADY_USED_MESSAGE;
        }

        // Check user existence by email if provided
        if (!empty($request->email)) {
            $result = UserHelper::checkUserExist(USER_TYPE_SEEKER, $request->email);
            if ($result) {
                $errors[] = 'This email id: ' . $request->email . self::ALREADY_USED_MESSAGE;
            }
        }

        return $errors;
    }

    /**
     * Validate employer registration data
     */
    public static function validateEmployerRegistrationData(Request $request): array
    {
        $request->validate([
            'name' => VALIDATE_NAME,
            'cname' => 'required',
            'mobile' => VALIDATE_MOBILE,
            'password' => VALIDATE_PASSWORD,
        ]);

        return [];
    }

    /**
     * Check if employer user or company already exists
     */
    public static function checkEmployerExistence(Request $request): array
    {
        $errors = [];

        // Check user existence by mobile
        $result = UserHelper::checkUserExist(USER_TYPE_EMPLOYER, $request->mobile);
        if ($result) {
            $errors[] = 'This mobile number: ' . $request->mobile . self::ALREADY_USED_MESSAGE;
        }

        // Check user existence by email if provided
        if (!empty($request->email)) {
            $result = UserHelper::checkUserExist(USER_TYPE_EMPLOYER, $request->email);
            if ($result) {
                $errors[] = 'This email id: ' . $request->email . self::ALREADY_USED_MESSAGE;
            }
        }

        // Check company existence
        $result = CompanyHelper::checkCompanyExist($request->cname);
        if ($result) {
            $errors[] = 'This company name: ' . $request->cname . self::ALREADY_USED_MESSAGE;
        }

        return $errors;
    }

    /**
     * Create job seeker user
     */
    public static function createJobSeekerUser(Request $request): ?User
    {
        try {
            return User::create([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email ?? null,
                'password' => Hash::make($request->password),
                'user_type' => USER_TYPE_SEEKER,
            ]);
        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error('createJobSeekerUser: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create job seeker profile
     */
    public static function createJobSeekerProfile(int $userId, Request $request): ?Profile
    {
        try {
            $profileData = [
                'user_id' => $userId,
                'gender' => $request->gender,
            ];
            if (!empty($request->dob)) {
                $profileData['dob'] = date('Y-m-d', strtotime($request->dob));
            }
            
            // Add state_id and city_id if provided
            if ($request->has('state_id') && !empty($request->state_id)) {
                $profileData['state_id'] = $request->state_id;
            }
            if ($request->has('city_id') && !empty($request->city_id)) {
                $profileData['city_id'] = $request->city_id;
            }
            
            return Profile::create($profileData);
        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error('createJobSeekerProfile: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Send OTP for user registration (job seeker or employer)
     * Returns the success message string
     * 
     * @param Request $request
     * @param string $userType
     * @return string
     */
    public static function requestUserOTP(Request $request, string $userType = USER_TYPE_SEEKER): string
    {
        $mobileOrEmail = $request->mobile ?? '';
        Log::channel('single')->info('requestUserOTP: start', ['mobile_or_email' => $mobileOrEmail, 'user_type' => $userType]);

        $otp = Otp::generateOTP($userType, $mobileOrEmail);
        Log::channel('single')->info('requestUserOTP: OTP generated and saved', ['mobile_or_email' => $mobileOrEmail]);

        $message = '';
        if (filter_var($mobileOrEmail, FILTER_VALIDATE_EMAIL)) {
            $message = 'OTP successfully sent to your email id :' . $mobileOrEmail;
            Log::channel('single')->info('requestUserOTP: detected email, skipping SMS', ['mobile_or_email' => $mobileOrEmail]);
        } else {
            Log::channel('single')->info('requestUserOTP: sending SMS', ['mobile' => $mobileOrEmail]);
            $smsResult = sendOtpSms($mobileOrEmail, $otp);
            Log::channel('single')->info('requestUserOTP: sendOtpSms result', ['mobile' => $mobileOrEmail, 'result' => $smsResult]);
            $message = 'OTP successfully sent to your mobile number :' . $mobileOrEmail;
        }
        return $message;
    }

    /**
     * Verify OTP and complete job seeker registration
     * Returns array with success status, user, and message
     * 
     * @param Request $request
     * @param string $userType
     * @param callable|null $onSuccess Optional callback to execute on successful registration (e.g., create token)
     * @return array ['success' => bool, 'user' => User|null, 'message' => string]
     */
    public static function verifyJobSeekerOTPAndRegister(
        Request $request, 
        string $userType = USER_TYPE_SEEKER,
        ?callable $onSuccess = null
    ): array {
        // Verify OTP
        $result = Otp::verifyOTP($request->mobile, $request->otp, $userType);
        if (!$result) {
            return [
                'success' => false,
                'user' => null,
                'message' => MESSAGE_OTP_EXPIRED
            ];
        }

        // Create user and profile
        $user = self::createJobSeekerUser($request);
        $profile = $user ? self::createJobSeekerProfile($user->id, $request) : null;
        
        if (!$user || !$profile) {
            return [
                'success' => false,
                'user' => null,
                'message' => 'Failed to create user or profile'
            ];
        }

        // Send user registration data to external API (non-blocking)
        try {
            sendUserRegistrationToAPI(
                $user->name,
                $user->mobile,
                $user->email,
                'Job Seeker registered via staffrakho.com'
            );
        } catch (\Exception $e) {
            // Silently fail - don't interrupt registration process
        }

        // Execute optional success callback (e.g., create token for API)
        if ($onSuccess && is_callable($onSuccess)) {
            $onSuccess($user);
        }

        return [
            'success' => true,
            'user' => $user,
            'message' => 'User registered successfully'
        ];
    }

    /**
     * Create employer user
     */
    public static function createEmployerUser(Request $request): ?User
    {
        try {
            return User::create([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email ?? null,
                'password' => Hash::make($request->password),
                'user_type' => USER_TYPE_EMPLOYER,
                'status' => '1',
            ]);
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Create company for employer
     */
    public static function createEmployerCompany(int $userId, Request $request): ?Company
    {
        try {
            $companyData = [
                'user_id' => $userId,
                'cname' => $request->cname,
                'slug' => Str::slug($request->cname),
            ];
            
            // Add state_id and city_id if provided
            if ($request->has('state_id') && !empty($request->state_id)) {
                $companyData['state_id'] = $request->state_id;
            }
            if ($request->has('city_id') && !empty($request->city_id)) {
                $companyData['city_id'] = $request->city_id;
            }
            
            return Company::create($companyData);
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Verify OTP and complete employer registration
     * Returns array with success status, user, and message
     * 
     * @param Request $request
     * @param string $userType
     * @param callable|null $onSuccess Optional callback to execute on successful registration
     * @return array ['success' => bool, 'user' => User|null, 'message' => string]
     */
    public static function verifyEmployerOTPAndRegister(
        Request $request, 
        string $userType = USER_TYPE_EMPLOYER,
        ?callable $onSuccess = null
    ): array {
        // Verify OTP
        $result = Otp::verifyOTP($request->mobile, $request->otp, $userType);
        if (!$result) {
            return [
                'success' => false,
                'user' => null,
                'message' => MESSAGE_OTP_EXPIRED
            ];
        }

        // Create user and company
        $user = self::createEmployerUser($request);
        $company = $user ? self::createEmployerCompany($user->id, $request) : null;
        
        if (!$user || !$company) {
            return [
                'success' => false,
                'user' => null,
                'message' => 'Failed to create user or company'
            ];
        }

        // Send user registration data to external API (non-blocking)
        try {
            $remark = 'Employer registered via staffrakho.com';
            if (!empty($request->cname)) {
                $remark .= ' - Company: ' . $request->cname;
            }
            sendUserRegistrationToAPI(
                $user->name,
                $user->mobile,
                $user->email,
                $remark
            );
        } catch (\Exception $e) {
            // Silently fail - don't interrupt registration process
        }

        // Execute optional success callback
        if ($onSuccess && is_callable($onSuccess)) {
            $onSuccess($user);
        }

        return [
            'success' => true,
            'user' => $user,
            'message' => 'Account registered successfully, Now you can login.'
        ];
    }
}
