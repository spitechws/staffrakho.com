<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Company;
use App\Models\Otp;
use App\Models\Profile;
use App\Models\User;
use App\Services\CommonHelper;
use App\Services\CompanyHelper;
use App\Services\UserHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\JsonResponse;
use Throwable;
use Illuminate\Support\Str;

class AuthController extends ApiController
{

    public function login(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'username' => 'required',
                'password' => VALIDATE_PASSWORD,
                'user_type' => Rule::in(API_USER_TYPE)
            ]);

            $field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
            $credentials = [
                $field => $request->username,
                'password' => $request->password,
                'user_type' => $request->user_type
            ];
            if (Auth::attempt($credentials)) {
                $user = User::find(Auth::user()->id);
                if($user->user_type==USER_TYPE_SEEKER){
                    $profile = Profile::where('user_id',$user->id)->first();
                    $user->photo = $profile->avatar;
                }else{
                    $company = Company::where('user_id',$user->id)->first();
                    $user->photo = $company->logo;
                }
                $user->token = CommonHelper::generateUserToken($user);;
                return $this->sendSuccess('User login successfully', $user);
            }
            return $this->sendError('Please enter valid username and password');
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }


    public function soscialLogin(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => 'required',
                'email' => VALIDATE_EMAIL,
                'social_id' => 'required',
                'social_type' => 'required'
            ]);

            $user = User::where('email', $request->email)->first();
            if (empty($user->id)) {
                $user = new User();
                $user->user_type = $request->user_type;
            }
            $user->name = $request->name;
            $user->email = $request->email;
            $user->social_id = $request->social_id;
            $user->social_type = $request->social_type;
            $user->user_type = USER_TYPE_SEEKER;
            $user->save();
            $user->token = $user->createToken('api-token')->plainTextToken;
            return $this->sendSuccess('User login successfully', $user);
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function register(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => VALIDATE_NAME,
                'mobile' => VALIDATE_MOBILE,
                'password' => VALIDATE_PASSWORD,
                'gender' => Rule::in(array_keys(GENDER_ARRAY))
            ]);

            $result = UserHelper::checkUserExist(USER_TYPE_SEEKER, $request->mobile);
            if ($result) {
                return $this->sendError('This mobile number :' . $request->mobile . ' is already used');
            }

            if (!empty($request->email)) {
                $result = UserHelper::checkUserExist(USER_TYPE_SEEKER, $request->email);
                if ($result) {
                    return $this->sendError('This email id :' . $request->email . ' is already used');
                }
            }


            $user = User::create([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email ?? null,
                'password' => Hash::make($request->password),
                'user_type' =>  USER_TYPE_SEEKER,
            ]);

            if (!empty($user->id)) {
                Profile::create([
                    'user_id' => $user->id,
                    'gender' => $request->gender,
                    'dob' => date('Y-m-d', strtotime($request->dob)),
                ]);
            }

            $user->token = $user->createToken('api-token')->plainTextToken;
            return $this->sendSuccess('User registered successfully', $user);
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function employerRegister(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => VALIDATE_NAME,
                'cname' => 'required',
                'mobile' => VALIDATE_MOBILE,
                'password' => VALIDATE_PASSWORD,
            ]);

            //validate new user mobile and email
            $result = UserHelper::checkUserExist(USER_TYPE_EMPLOYER, $request->mobile);
            if ($result) {
                return $this->sendError('This mobile number :' . $request->mobile . ' is already used');
            }

            if (!empty($request->email)) {
                $result = UserHelper::checkUserExist(USER_TYPE_EMPLOYER, $request->email);
                if ($result) {
                    return $this->sendError('This email id :' . $request->email . ' is already used');
                }
            }

            $result = CompanyHelper::checkCompanyExist($request->cname);
            if ($result) {
                return $this->sendError('This company name :' . $request->cname . ' is already used');
            }

            $user = User::create([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'user_type' =>  USER_TYPE_EMPLOYER,
            ]);

            if (!empty($user->id)) {
                Company::create([
                    'user_id' => $user->id,
                    'cname' => $request->cname,
                    'slug' => Str::slug($request->cname),
                ]);
                $user->sendEmailVerificationNotification();
            }

            $user->token = $user->createToken('api-token')->plainTextToken;
            return $this->sendSuccess('Employer registered successfully', $user);
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return $this->sendSuccess('User logout successfully');
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function forgotPassword(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required',
                'user_type' => 'required|' . Rule::in(API_USER_TYPE)
            ]);

            $result = $this->validateMobileOrEmail($request->username, 'username');
            if (!$result[STATUS]) {
                return $this->sendError($result[MESSAGE]);
            }

            $model = UserHelper::getApiUser($request->user_type, $request->username);
            if (!empty($model->id)) {
                $otp = Otp::generateOTP($model->user_type, $model->mobile);
                $msg = $this->sendEmailorOTP($request->username, $otp);
                return $this->sendSuccess($msg);
            } else {
                if (preg_match(REGX_MOBILE, $request->username)) {
                    return $this->sendError('This mobile number:' . $request->username . ' not registered with us');
                } else if (filter_var($request->username, FILTER_VALIDATE_EMAIL)) {
                    return $this->sendError('This email id :' . $request->username . ' not registered with us');
                }
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function resetPassword(Request $request)
    {
        try {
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
                } else if (filter_var($request->username, FILTER_VALIDATE_EMAIL)) {
                    return $this->sendError('This email id :' . $request->username . ' not registered with us');
                }
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }
}
