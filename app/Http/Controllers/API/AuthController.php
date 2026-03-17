<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Company;
use App\Models\Otp;
use App\Models\Profile;
use App\Models\User;
use App\Services\CommonHelper;
use App\Services\UserHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Support\Str;

class AuthController extends ApiController
{
    public function login(Request $request): JsonResponse
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $request->validate([
                'username' => 'required',
                'password' => VALIDATE_PASSWORD,
                'user_type' => Rule::in(API_ALL_USER_TYPE)
            ]);

            $model = UserHelper::getApiUser($request->user_type, $request->username);
            if (empty($model->id)) {
                return $this->sendUserNotFoundError($request->username);
            }

            $field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
            $credentials = [
                $field => $request->username,
                'password' => $request->password,
                'user_type' => $request->user_type
            ];
            if (Auth::attempt($credentials)) {
                $user = User::find(Auth::user()->id);
                if ($user->user_type == USER_TYPE_SEEKER) {
                    $profile = Profile::where('user_id', $user->id)->first();
                    $user->photo = $profile->avatar ?? null;
                } elseif ($user->user_type == USER_TYPE_EMPLOYER) {
                    $company = Company::where('user_id', $user->id)->first();
                    $user->photo = $company->logo ?? null;
                } else {
                    $user->photo = null;
                }
                $user->token = CommonHelper::generateUserToken($user);;
                return $this->sendSuccess('User login successfully', $user);
            }
            return $this->sendError('Please enter valid username and password');
        });
    }


    public function soscialLogin(Request $request): JsonResponse
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $request->validate([
                'name' => 'required',
                'email' => VALIDATE_EMAIL,
                'social_id' => 'required',
                'social_type' => 'required'
            ]);

            $user = User::where('email', $request->email)->first();
            $isNewUser = empty($user->id);
            
            if ($isNewUser) {
                $user = new User();
                $user->user_type = $request->user_type;
            }
            $user->name = $request->name;
            $user->email = $request->email;
            $user->social_id = $request->social_id;
            $user->social_type = $request->social_type;
            $user->user_type = USER_TYPE_SEEKER;
            $user->save();
            
            // Send user registration data to external API for new users only (non-blocking)
            if ($isNewUser) {
                try {
                    sendUserRegistrationToAPI(
                        $user->name,
                        $user->mobile ?? '',
                        $user->email,
                        'Job Seeker registered via social login (' . $request->social_type . ') - staffrakho.com'
                    );
                } catch (\Exception $e) {
                    // Silently fail - don't interrupt login process
                }
            }
            
            $user->token = $user->createToken('api-token')->plainTextToken;
            return $this->sendSuccess('User login successfully', $user);
        });
    }

    public function register(Request $request): JsonResponse
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            Log::channel('single')->info('API register: request received', [
                'mobile' => $request->mobile ?? null,
                'email' => $request->email ?? null,
                'has_otp' => !empty($request->otp),
            ]);

            // Step 1 & 2: Validate and check existence
            $errors = array_merge(
                UserHelper::validateJobSeekerRegistrationData($request),
                UserHelper::checkJobSeekerExistence($request)
            );
            if (!empty($errors)) {
                Log::channel('single')->warning('API register: validation or existence errors', ['errors' => $errors]);
                return $this->sendError(implode(', ', $errors));
            }

            // Step 3: Handle OTP flow
            if (empty($request->otp)) {
                Log::channel('single')->info('API register: requesting OTP for mobile', ['mobile' => $request->mobile]);
                $message = UserHelper::requestUserOTP($request);
                Log::channel('single')->info('API register: OTP request completed', ['mobile' => $request->mobile, 'response_message' => $message]);
                return $this->sendSuccess($message);
            } else {
                $result = UserHelper::verifyJobSeekerOTPAndRegister(
                    $request,
                    USER_TYPE_SEEKER,
                    function ($user) {
                        $this->completeJobSeekerRegistration($user);
                    }
                );
                
                if (!$result['success']) {
                    return $this->sendError($result['message']);
                }
                
                return $this->sendSuccess($result['message'], $result['user']);
            }
        });
    }



    /**
     * Complete job seeker registration process
     */
    private function completeJobSeekerRegistration(User $user): void
    {
        $user->token = $user->createToken('api-token')->plainTextToken;
    }

    public function employerRegister(Request $request): JsonResponse
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            // Step 1 & 2: Validate and check existence
            $errors = array_merge(
                UserHelper::validateEmployerRegistrationData($request),
                UserHelper::checkEmployerExistence($request)
            );
            if (!empty($errors)) {
                return $this->sendError(implode(', ', $errors));
            }

            // Step 3: Handle OTP flow
            return empty($request->otp)
                ? $this->handleOTPRequest($request)
                : $this->handleOTPVerification($request);
        });
    }


    /**
     * Handle OTP request for employer registration
     */
    private function handleOTPRequest(Request $request): JsonResponse
    {
        $otp = Otp::generateOTP(USER_TYPE_EMPLOYER, $request->mobile);
        $msg = $this->sendEmailorOTP($request->mobile, $otp);
        return $this->sendSuccess($msg);
    }

    /**
     * Handle OTP verification and complete registration
     */
    private function handleOTPVerification(Request $request): JsonResponse
    {
        // Verify OTP
        $result = Otp::verifyOTP($request->mobile, $request->otp, USER_TYPE_EMPLOYER);
        if (!$result) {
            return $this->sendError(MESSAGE_OTP_EXPIRED);
        }

        // Create user
        $user = $this->createEmployerUser($request);
        if (!$user) {
            return $this->sendError('Failed to create user');
        }

        // Create company
        $company = $this->createEmployerCompany($user->id, $request);
        if (!$company) {
            return $this->sendError('Failed to create company');
        }

        // Send user registration data to external API (non-blocking)
        try {
            $remark = 'Employer registered via staffrakho.com - Company: ' . $request->cname;
            sendUserRegistrationToAPI(
                $user->name,
                $user->mobile,
                $user->email,
                $remark
            );
        } catch (\Exception $e) {
            // Silently fail - don't interrupt registration process
        }

        // Complete registration
        $this->completeEmployerRegistration($user);

        return $this->sendSuccess('Employer registered successfully', $user);
    }

    /**
     * Create employer user
     */
    private function createEmployerUser(Request $request): ?User
    {
        return $this->executeSafely(function () use ($request) {
            return User::create([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'user_type' => USER_TYPE_EMPLOYER,
            ]);
        });
    }

    /**
     * Create employer company
     */
    private function createEmployerCompany(int $userId, Request $request): ?Company
    {
        return $this->executeSafely(function () use ($userId, $request) {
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
        });
    }

    /**
     * Complete employer registration process
     */
    private function completeEmployerRegistration(User $user): void
    {
        $user->sendEmailVerificationNotification();
        $user->token = $user->createToken('api-token')->plainTextToken;
    }

    // -------------------------------------------------------------------------
    // Mobile-first flow (Screen 1 + Screen 2)
    // -------------------------------------------------------------------------

    /**
     * Screen 1: check if mobile is registered.
     * - Registered  → return is_registered=true + user_type (app shows password field)
     * - New mobile  → generate OTP, send SMS, return is_registered=false (app shows OTP field)
     */
    public function checkMobile(Request $request): JsonResponse
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $request->validate(['mobile' => VALIDATE_MOBILE]);

            $user = UserHelper::findUserByMobile($request->mobile);

            if ($user) {
                return $this->sendSuccess('Please enter your password to login', [
                    'is_registered' => true,
                    'user_type'     => $user->user_type,
                ]);
            }

            // New mobile: generate OTP and send SMS
            $otp = Otp::generateOTP('mobile_verify', $request->mobile);
            try {
                sendOtpSms($request->mobile, $otp);
            } catch (\Exception $e) {
                // SMS failure must not block the flow
            }

            return $this->sendSuccess('OTP sent to your mobile number: ' . $request->mobile, [
                'is_registered' => false,
            ]);
        });
    }

    /**
     * Screen 1 (login path): login with mobile + password (no user_type required).
     */
    public function mobileLogin(Request $request): JsonResponse
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $request->validate([
                'mobile'   => VALIDATE_MOBILE,
                'password' => VALIDATE_PASSWORD,
            ]);

            $user = UserHelper::findUserByMobile($request->mobile);
            if (!$user) {
                return $this->sendError('This mobile number: ' . $request->mobile . ' is not registered with us');
            }

            if (!Auth::attempt(['mobile' => $request->mobile, 'password' => $request->password, 'user_type' => $user->user_type])) {
                return $this->sendError('Invalid mobile or password');
            }

            $user = User::find(Auth::user()->id);
            if ($user->user_type === USER_TYPE_SEEKER) {
                $profile = Profile::where('user_id', $user->id)->first();
                $user->photo = $profile->avatar ?? null;
            } else {
                $company = Company::where('user_id', $user->id)->first();
                $user->photo = $company->logo ?? null;
            }
            $user->token = CommonHelper::generateUserToken($user);

            return $this->sendSuccess('User login successfully', $user);
        });
    }

    /**
     * Screen 2: unified registration for seeker and employer.
     * Requires OTP generated by checkMobile (module = 'mobile_verify').
     *
     * Seeker fields:  name, mobile, password, password_confirmation, user_type, otp, gender
     * Employer fields: name, mobile, password, password_confirmation, user_type, otp, cname
     */
    public function unifiedRegister(Request $request): JsonResponse
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $request->validate([
                'user_type'             => 'required|' . \Illuminate\Validation\Rule::in(API_USER_TYPE),
                'name'                  => VALIDATE_NAME,
                'mobile'                => VALIDATE_MOBILE,
                'password'              => VALIDATE_PASSWORD . '|confirmed',
                'password_confirmation' => 'required',
                'otp'                   => VALIDATE_OTP,
            ]);

            // Type-specific validation
            if ($request->user_type === USER_TYPE_SEEKER) {
                $request->validate([
                    'gender' => 'required|' . \Illuminate\Validation\Rule::in(array_keys(GENDER_ARRAY)),
                ]);
            } else {
                $request->validate(['cname' => 'required']);
            }

            // Duplicate mobile check
            if (UserHelper::checkUserExist($request->user_type, $request->mobile)) {
                return $this->sendError('This mobile number: ' . $request->mobile . ' is already used');
            }

            // Verify OTP (generated by checkMobile)
            if (!Otp::verifyOTP($request->mobile, $request->otp, 'mobile_verify')) {
                return $this->sendError(MESSAGE_OTP_EXPIRED);
            }

            if ($request->user_type === USER_TYPE_SEEKER) {
                $user    = UserHelper::createJobSeekerUser($request);
                $profile = $user ? UserHelper::createJobSeekerProfile($user->id, $request) : null;

                if (!$user || !$profile) {
                    return $this->sendError('Failed to create account');
                }
            } else {
                $user    = UserHelper::createEmployerUser($request);
                $company = $user ? UserHelper::createEmployerCompany($user->id, $request) : null;

                if (!$user || !$company) {
                    return $this->sendError('Failed to create account');
                }
            }

            // Notify external API (non-blocking)
            try {
                sendUserRegistrationToAPI($user->name, $user->mobile, $user->email ?? '', 'Registered via staffrakho.com (' . $request->user_type . ')');
            } catch (\Exception $e) {
                // silently ignore
            }

            $user->token = CommonHelper::generateUserToken($user);

            return $this->sendSuccess('Account registered successfully', $user);
        });
    }

    public function logout(Request $request): JsonResponse
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $request->user()->currentAccessToken()->delete();
            return $this->sendSuccess('User logout successfully');
        });
    }

    public function forgotPassword(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $request->validate([
                'username' => 'required',
                'user_type' => 'required|' . Rule::in(API_USER_TYPE)
            ]);

            $result = $this->validateMobileOrEmail($request->username, 'username');
            if (!$result[STATUS]) {
                return $this->sendError($result[MESSAGE]);
            }

            $model = UserHelper::getApiUser($request->user_type, $request->username);
            if (empty($model->id)) {
                return $this->sendUserNotFoundError($request->username);
            }

            return $this->handleForgotPasswordOTP($model, $request->username);
        });
    }

    /**
     * Handle OTP generation and sending for forgot password
     */
    private function handleForgotPasswordOTP($user, string $username): JsonResponse
    {
        $otp = Otp::generateOTP($user->user_type, $user->mobile);
        $this->sendEmailorOTP($username, $otp);
        return $this->sendSuccess($otp);
    }

    /**
     * Generate appropriate error message for user not found
     */
    private function sendUserNotFoundError(string $username): JsonResponse
    {
        if (preg_match(REGX_MOBILE, $username)) {
            return $this->sendError('This mobile number:' . $username . ' not registered with us');
        }

        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            return $this->sendError('This email id :' . $username . ' not registered with us');
        }

        return $this->sendError('User not found');
    }

    public function resetPassword(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $request->validate([
                'otp' => 'required',
                'username' => 'required',
                'user_type' => 'required|' . Rule::in(API_USER_TYPE),
                'password' => VALIDATE_PASSWORD . '|confirmed',
                'password_confirmation' => 'required'
            ]);

            $result = $this->validateMobileOrEmail($request->username, 'username');
            if (!$result[STATUS]) {
                return $this->sendError($result[MESSAGE]);
            }

            $model =  UserHelper::getApiUser($request->user_type, $request->username);
            if (!empty($model->id)) {
                if (Otp::verifyOTP($request->username, $request->otp, $model->user_type)) {
                    Otp::removeOTP($request->username, $model->user_type);
                    $model->password = Hash::make($request->password);
                    $model->save();
                    return $this->sendSuccess('Password updated successfully');
                } else {
                    return $this->sendError(MESSAGE_OTP_EXPIRED);
                }
            } else {
                if (preg_match(REGX_MOBILE, $request->username)) {
                    return $this->sendError('This mobile number:' . $request->username . ' not registered with us');
                } elseif (filter_var($request->username, FILTER_VALIDATE_EMAIL)) {
                    return $this->sendError('This email id :' . $request->username . ' not registered with us');
                }
            }
        });
    }
}
