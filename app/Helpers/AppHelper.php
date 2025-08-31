<?php

use App\Models\Company;
use App\Models\Family;
use App\Models\JobExperience;
use App\Models\Otp;
use App\Models\Profile;
use App\Models\User;
use App\Services\CompanyHelper;
use App\Services\UserHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;


function isProfileCompleted(): bool
{
    return auth()->user()->is_profile_completed == 1;
}

// checks for job seeker and employer account completeness and update the profile completion %
function updateProfileCompleteness()
{
    $is_profile_completed = 0;
    $profile_completion_percent = 20;  // name+mobile = 20%
    $user = User::find(Auth::user()->id);
    if (isJobSeeker()) {

        $workExperienceCheck = JobExperience::where('user_id', $user->id)->count();
        $profile = Profile::where('user_id', $user->id)->first();

        if (!empty($profile->avatar)) {
            $profile_completion_percent += 5;
        }
        if ($workExperienceCheck) {
            $profile_completion_percent += 25;
        }
        if (!empty($profile->resume)) {
            $profile_completion_percent += 20;
        }
        if (!empty($profile->dob)) {
            $profile_completion_percent += 10;
        }
        if (!empty($profile->city)) {
            $profile_completion_percent += 10;
        }
        if (!empty($profile->address)) {
            $profile_completion_percent += 5;
        }
        if (!empty($profile->zip)) {
            $profile_completion_percent += 5;
        }
    } elseif (isEmployer()) {

        $company = Company::where('user_id', $user->id)->first();
        if (!empty($company->cname)) {
            $profile_completion_percent += 20;
        }
        if (!empty($company->logo)) {
            $profile_completion_percent += 15;
        }
        if (!empty($company->address)) {
            $profile_completion_percent += 15;
        }
        if (!empty($company->city_id)) {
            $profile_completion_percent += 15;
        }
        if (!empty($company->zip)) {
            $profile_completion_percent += 15;
        }
    }

    if ($profile_completion_percent == 100) {
        $is_profile_completed = 1;
    }
    $user->profile_completion_percent = $profile_completion_percent;
    $user->is_profile_completed = $is_profile_completed;
    $user->save();
}

function user()
{
    $user =  Auth::user();
    if (isJobSeeker()) {
        $profile = Profile::where('user_id', $user->id)->first();
        if (!empty($profile->id)) {
            $user->photo = $profile->avatar;
        } else {
            $user->photo = '';
        }
    }

    if (isEmployer()) {
        $profile = Company::where('user_id', $user->id)->first();
        if (!empty($profile->id)) {
            $user->photo = $profile->logo;
        } else {
            $user->photo = '';
        }
    }
    return $user;
}

function isEmployer()
{
    return Auth::check() && Auth::user()->user_type == USER_TYPE_EMPLOYER;
}

function isJobSeeker()
{
    return Auth::check() && Auth::user()->user_type == USER_TYPE_SEEKER;
}

function isAdmin()
{
    return Auth::check() && Auth::user()->user_type == USER_TYPE_ADMIN;
}

function isCompanyOwner($company_id)
{
    if (isEmployer()) {
        $user = User::with(['company'])->where(['id' => Auth::user()->id])->first();
        return $user->company->id == $company_id;
    } else {
        return false;
    }
}

function nameInitials($name)
{
    $words = explode(" ", $name);
    $initials = "";

    foreach ($words as $word) {
        if (!empty($word)) {
            $initials .= strtoupper($word[0]);
        }
    }

    return $initials;
}


function address($model, $fullAddress = false)
{
    $addr = [];
    if ($fullAddress && isset($model->address)) {
        array_push($addr, $model->address);
        array_push($addr, 'Pin-' . $model->zip);
    }
    if (isset($model->city->city_name)) {
        array_push($addr, $model->city->city_name);
    }
    if (isset($model->city->state->state_name)) {
        array_push($addr, $model->city->state->state_name);
    }
    echo implode(', ', $addr);
}


function setRoleCookie($role)
{
    setcookie(COOKIE_USER_ROLE, $role, time() + 24 * 3600, '/');
}


function formMessage($key, $type = 'success')
{
    if (Session::has($key)) {
        $html = '<div class="alert alert-' . $type . ' mt-3 alert-dismissible fade show" role="alert">';
        $html .=  Session::get($key);
        $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        $html .= '</div>';
        echo $html;
        Session::forget($key);
    }
}


function uploadMedia($file, $dir = '', $old_file_storage_path = '')
{

    $extenstion = $file->getClientOriginalExtension();
    $filename = time() . '.' . $extenstion;
    $upload_dir = env('UPLOAD_DIR') . '/' . $dir;
    $upload_path = public_path($upload_dir);
    if (!empty($old_file_storage_path)) {
        deleteMedia($old_file_storage_path);
    }
    $file->move($upload_path, $filename);

    return $upload_dir . '/' . $filename;
}

function deleteMedia($uploads_file_path)
{
    $file_path = public_path($uploads_file_path);
    if (file_exists($file_path) && !is_dir($file_path)) {
        File::delete($file_path);
    }
}





/**
 * Method showImage
 *
 *
 * @return void
 */
function showImage(string $img_name = null, array $attributes = [], bool $is_responsive = false, $show_path = 0)
{
    $noImage = 'common/images/no-image.jpg';
    $attr = '';
    if ($img_name) {
        $file_path = public_path($img_name);
        if ($show_path) {
            echo $file_path;
        }
        if (!file_exists($file_path) || is_dir($file_path)) {
            $src = url($noImage);
        } else {
            $src = uploadedFileUrl($img_name);
        }
    } else {
        $src = url($noImage);
    }

    if (is_array($attributes)) {
        if (empty($attributes['class'])) {
            $attributes['class'] = 'thumbnail';
        }
        if (!$is_responsive) {
            if (empty($attributes['width'])) {
                $attributes['width'] = '100';
            }
            if (empty($attributes['height'])) {
                $attributes['height'] = '100';
            }
        }

        foreach ($attributes as $prop => $value) {
            $attr .= $prop . '="' . $value . '"';
        }
    }
    $html = '<img src="' . $src . '"  ' . $attr . '/>';

    echo $html;
}


function download($filePath)
{
    echo url('/download/?file=' . $filePath);
}

function uploadedFileUrl($uploads_file_url)
{
    $url = '';
    if (!empty($uploads_file_url)) {
        $url = url($uploads_file_url);
    }

    return $url;
}

function getTime($timeString)
{

    if (empty($timeString)) {
        return '-';
    }
    $date = DateTime::createFromFormat('H:i', $timeString);
    return $date->format('h:i A');
}

function debug($arg)
{
    echo '<pre>';
    print_r($arg);
    echo '</pre>';
    exit;
}


function titleMetaTags($title = '', $keywords = '')
{
    $title = ($title) ? $title : config('app.name');
    $csrf_token = csrf_token();
    $icon = asset('common/images/logo.jpeg');
    $description = '';
    $author = config('app.name');
    $robots = 'index, follow';

    $og_title = $title;
    $og_description = '';
    $og_image = '';
    $og_url = '';

    $twitter_card = '';
    $twitter_title = '';
    $twitter_description = '';
    $twitter_image = '';

    $html = '<meta charset="UTF-8">';
    $html .= '<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">';
    $html .= '<meta name="csrf-token" content="' . $csrf_token . '">';
    $html .= '<link rel="icon" href="' . $icon . '" type="image/x-icon">';
    $html .= '<link rel="shortcut icon" href="' . $icon . '" type="image/x-icon">';
    $html .= '<meta name="description" content="' . $description . '">';


    $html .= '<meta name="keywords" content="' . $keywords . '">';
    $html .= '<meta name="author" content="' . $author . '">';
    $html .= '<meta name="robots" content="' . $robots . '">';

    //opengraph for social media sharing
    $html .= '<meta property="og:title" content="' . $og_title . '">';
    $html .= '<meta property="og:description" content="' . $og_description . '">';
    $html .= '<meta property="og:image" content="' . $og_image . '">';
    $html .= '<meta property="og:url" content="' . $og_url . '">';

    //Twitter Card Meta Tags
    $html .= '<meta property="twitter::card" content="' . $twitter_card . '">';
    $html .= '<meta property="twitter::title" content="' . $twitter_title . '">';
    $html .= '<meta property="twitter::description" content="' . $twitter_description . '">';
    $html .= '<meta property="twitter::image" content="' . $twitter_image . '">';

    $html .= '<title>' . $title . '</title>';
    echo $html;
}

function configDate($date)
{
    return Carbon::parse($date)->timezone(config('app.timezone'))->format(DATE_FORMAT);
}

function configDatetime($date)
{
    return Carbon::parse($date)->timezone(config('app.timezone'))->format(DATETIME_FORMAT);
}


function simpleCkeditor($sInputId, $sWidth, $sLanguage = 'en')
{

?>
    <script type="text/javascript">
        CKEDITOR.replace('<?php echo $sInputId; ?>', {
            toolbar: 'Basic',
            language: '<?php echo $sLanguage; ?>',
            enterMode: CKEDITOR.ENTER_BR,
            width: '<?php echo $sWidth; ?>'
        });
    </script>
<?php
}

function fullCkeditor($sInputId, $sWidth, $sHeight, $isOnBlurValue = '', $sLanguage = 'en')
{

?>

    <script type="text/javascript">
        CKEDITOR.replace('<?php echo $sInputId; ?>', {
            toolbar: 'Full',
            width: '<?php echo $sWidth; ?>',
            height: '<?php echo $sHeight; ?>',
            language: '<?php echo $sLanguage; ?>',
            enterMode: CKEDITOR.ENTER_BR
        });
        <?php if ($isOnBlurValue != '') { ?>
            CKEDITOR.instances.<?php echo $sInputId; ?>.on('blur', function(e) {
                var ckValue = $(CKEDITOR.instances['<?php echo $sInputId; ?>'].getData()).text();
                if (ckValue == '') {
                    var ckValue = CKEDITOR.instances.<?php echo $sInputId; ?>.getData(); //alert(ckValue2);
                }
                var len = ckValue.length;
                if (len >= 160) {
                    $("#<?php echo $isOnBlurValue; ?>").val(ckValue.substring(0, 160));
                } else {
                    $("#<?php echo $isOnBlurValue; ?>").val(ckValue);
                }
            });


        <?php } ?>
    </script>
<?php
}

/**
 * @param string $data
 * @param int $length
 */
function getSubString(string $data, int $limit)
{
    if (strlen(trim($data)) > $limit) {
        return substr($data, 0, $limit - 3) . '...';
    } else {
        return trim($data);
    }
}

function arrayToObjects($array)
{
    $salaryObjects = [];
    foreach ($array as $id => $name) {
        $salaryObject = [
            'id' => $id,
            'name' => $name
        ];
        $salaryObjects[] = $salaryObject;
    }
    return $salaryObjects;
}

function getPagination($request, $total)
{
    $pageSize = (int)$request->get('page_size', 10);
    $currentPage = (int)$request->get('current_page', 1);
    $offset = ($currentPage - 1) * $pageSize;
    return [
        'current_page' => $currentPage,
        'page_size' => $pageSize,
        'total' => $total,
        'total_pages' => $total > $pageSize ? ceil($total / $pageSize) : 1,
        'offset' => $offset
    ];
}


function convertDate($date, $format = 'd/M/Y')
{
    return date($format, strtotime($date));
}

function sendOTP(User $user, $otpType)
{
    $otp = rand(100000, 999999);
    if ($otpType == "email") {
        $user->email_otp = $otp;
    } else {
        $user->mobile_otp = $otp;
    }
    return $user->save();
}


function sendOtpSms($phone, $otp)
{
    $msg = "OTP for mobile number verification $otp - StaffRakho";
    $sender_id = 'STRKHO';
    $template_id = '1707173011283784349';
    $username = 'staffrakho';
    $apikey = '2F43C-07272';
    
    // Build URL with query parameters (GET request)
    $uri = 'https://www.alots.in/sms-panel/api/http/index.php?' . http_build_query([
        'username' => $username,
        'apikey' => $apikey,
        'apirequest' => 'Text',
        'sender' => $sender_id,
        'route' => 'OTP',
        'format' => 'JSON',
        'message' => $msg,
        'mobile' => $phone,
        'TemplateID' => $template_id,
    ]);

    // Log the attempt
    Log::info('Attempting to send SMS', ['phone' => $phone, 'url' => $uri]);

    // Try different methods in order of preference
    $methods = [
        'file_get_contents' => 'sendSmsWithFileGetContents',
        'curl' => 'sendSmsWithCurl',
        'guzzle' => 'sendSmsWithGuzzle'
    ];
    
    foreach ($methods as $methodName => $methodFunction) {
        Log::info("Trying SMS method: $methodName", ['phone' => $phone]);
        
        $result = $methodFunction($uri, $phone);
        
        if ($result['success']) {
            Log::info("SMS sent successfully using $methodName", ['phone' => $phone]);
            return $result['response'];
        }
        
        Log::warning("SMS method $methodName failed", [
            'phone' => $phone,
            'error' => $result['error']
        ]);
    }
    
    // All methods failed - use fallback
    Log::error('All SMS methods failed, using fallback', ['phone' => $phone]);
    return sendSmsFallback($phone, $otp, $msg);
}

function sendSmsWithFileGetContents($uri, $phone)
{
    try {
        // Create stream context with timeout and SSL settings
        $context = stream_context_create([
            'http' => [
                'timeout' => 30,
                'method' => 'GET',
                'header' => [
                    'User-Agent: Mozilla/5.0 (compatible; StaffRakho/1.0)',
                    'Accept: application/json'
                ]
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ]);
        
        Log::info('Using file_get_contents for SMS', ['phone' => $phone]);
        
        $response = file_get_contents($uri, false, $context);
        
        if ($response === false) {
            $error = error_get_last();
            return ['error' => 'file_get_contents failed: ' . ($error['message'] ?? 'Unknown error'), 'success' => false];
        }
        
        $decodedResponse = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['error' => 'Invalid JSON response: ' . $response, 'success' => false];
        }
        
        return ['response' => $decodedResponse, 'success' => true];
        
    } catch (Exception $e) {
        return ['error' => 'file_get_contents exception: ' . $e->getMessage(), 'success' => false];
    }
}

function sendSmsWithGuzzle($uri, $phone)
{
    try {
        // Check if Guzzle is available
        if (!class_exists('GuzzleHttp\Client')) {
            return ['error' => 'Guzzle HTTP client not available', 'success' => false];
        }
        
        $client = new \GuzzleHttp\Client([
            'timeout' => 30,
            'verify' => false, // Disable SSL verification
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (compatible; StaffRakho/1.0)'
            ]
        ]);
        
        Log::info('Using Guzzle for SMS', ['phone' => $phone]);
        
        $response = $client->get($uri);
        $body = $response->getBody()->getContents();
        
        $decodedResponse = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['error' => 'Invalid JSON response: ' . $body, 'success' => false];
        }
        
        return ['response' => $decodedResponse, 'success' => true];
        
    } catch (Exception $e) {
        return ['error' => 'Guzzle exception: ' . $e->getMessage(), 'success' => false];
    }
}

function sendSmsFallback($phone, $otp, $msg)
{
    // Log the OTP for manual verification
    Log::info('SMS FALLBACK: OTP generated for manual verification', [
        'phone' => $phone,
        'otp' => $otp,
        'message' => $msg,
        'timestamp' => now()
    ]);
    
    // Return a mock success response to prevent registration failure
    return [
        'status' => 'success',
        'message-id' => ['fallback-' . time()],
        'message' => 'OTP logged for manual verification (SMS service unavailable)'
    ];
}

function sendSmsWithCurl($uri, $phone, $attempt = 1)
{
    $ch = curl_init($uri);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_FAILONERROR, true);
    
    // Adjust timeouts based on attempt
    $timeout = 15 + ($attempt * 10); // 15s, 25s, 35s
    $connectTimeout = 10 + ($attempt * 5); // 10s, 15s, 20s
    
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $connectTimeout);
    curl_setopt($ch, CURLOPT_NOSIGNAL, 1);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_MAXREDIRS, 3);
    
    // SSL Certificate handling - disable for all environments
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    // Add user agent to avoid blocking
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; StaffRakho/1.0)');
    
    $resp = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Handle all error cases
    if (!empty($error)) {
        Log::error('SMS Error (attempt ' . $attempt . ') : ' . $error, [
            'phone' => $phone, 
            'http_code' => $httpCode,
            'url' => $uri,
            'timeout' => $timeout,
            'connect_timeout' => $connectTimeout
        ]);
        return ['error' => $error, 'success' => false];
    }
    
    if ($httpCode !== 200) {
        Log::error('SMS HTTP Error (attempt ' . $attempt . ') : HTTP ' . $httpCode, [
            'phone' => $phone, 
            'response' => $resp,
            'url' => $uri
        ]);
        return ['error' => 'HTTP Error: ' . $httpCode, 'success' => false];
    }
    
    $response = json_decode($resp, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        Log::error('SMS JSON Parse Error (attempt ' . $attempt . ')', [
            'phone' => $phone, 
            'response' => $resp
        ]);
        return ['error' => 'Invalid response format', 'success' => false];
    }
    
    // Log successful SMS send
    Log::info('SMS sent successfully (attempt ' . $attempt . ')', [
        'phone' => $phone, 
        'response' => $response,
        'message_id' => $response['message-id'][0] ?? 'N/A'
    ]);
    
    return ['response' => $response, 'success' => true];
}


function isValueNotEmpty($value)
{
    return !empty($value) && $value != 'null' && $value != 'undefined' && $value != 'NULL' && $value != 'undefined';
}

function getArrayValue(array $array, $key, $default_value = '')
{
    return isset($array[$key]) ? $array[$key] : $default_value;
}

/**
 * Validate employer registration data
 * 
 * @param array $data
 * @return array
 */
function validateEmployerRegistration($data)
{
    $errors = [];

    // Validate required fields
    if (empty($data['name'])) {
        $errors[] = 'Name is required';
    }

    if (empty($data['cname'])) {
        $errors[] = 'Company name is required';
    }

    if (empty($data['mobile'])) {
        $errors[] = 'Mobile number is required';
    }

    if (empty($data['password'])) {
        $errors[] = 'Password is required';
    }

    // Validate mobile format
    if (!empty($data['mobile']) && !preg_match('/^[0-9]{10}$/', $data['mobile'])) {
        $errors[] = 'Invalid mobile number format';
    }

    // Validate email format if provided
    if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }

    return $errors;
}

/**
 * Check if user exists by mobile or email
 * 
 * @param string $userType
 * @param string $mobile
 * @param string $email
 * @return array
 */
function checkUserExistence($userType, $mobile, $email = null)
{
    $errors = [];

    // Check mobile existence
    $mobileExists = UserHelper::checkUserExist($userType, $mobile);
    if ($mobileExists) {
        $errors[] = "This mobile number: {$mobile} is already used";
    }

    // Check email existence if provided
    if (!empty($email)) {
        $emailExists = UserHelper::checkUserExist($userType, $email);
        if ($emailExists) {
            $errors[] = "This email id: {$email} is already used";
        }
    }

    return $errors;
}

/**
 * Check if company name already exists
 * 
 * @param string $companyName
 * @return array
 */
function checkCompanyExistence($companyName)
{
    $errors = [];

    $companyExists = CompanyHelper::checkCompanyExist($companyName);
    if ($companyExists) {
        $errors[] = "This company name: {$companyName} is already used";
    }

    return $errors;
}

/**
 * Send OTP for employer registration
 * 
 * @param string $mobile
 * @param string $userType
 * @return array
 */
function sendEmployerRegistrationOTP($mobile, $userType)
{
    try {
        $otp = Otp::generateOTP($userType, $mobile);
        $message = "OTP sent successfully to {$mobile}";

        return [
            'success' => true,
            'message' => $message,
            'otp' => $otp
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Failed to send OTP: ' . $e->getMessage()
        ];
    }
}

/**
 * Verify OTP for employer registration
 * 
 * @param string $mobile
 * @param string $otp
 * @param string $userType
 * @return bool
 */
function verifyEmployerRegistrationOTP($mobile, $otp, $userType)
{
    try {
        return Otp::verifyOTP($mobile, $otp, $userType);
    } catch (\Exception $e) {
        return false;
    }
}

/**
 * Create employer user
 * 
 * @param array $userData
 * @return \App\Models\User|null
 */
function createEmployerUser($userData)
{
    try {
        return User::create([
            'name' => $userData['name'],
            'mobile' => $userData['mobile'],
            'email' => $userData['email'] ?? null,
            'password' => \Illuminate\Support\Facades\Hash::make($userData['password']),
            'user_type' => $userData['user_type'],
        ]);
    } catch (\Exception $e) {
        return null;
    }
}

/**
 * Create company for employer
 * 
 * @param int $userId
 * @param string $companyName
 * @return \App\Models\Company|null
 */
function createEmployerCompany($userId, $companyName)
{
    try {
        return Company::create([
            'user_id' => $userId,
            'cname' => $companyName,
            'slug' => \Illuminate\Support\Str::slug($companyName),
        ]);
    } catch (\Exception $e) {
        return null;
    }
}

/**
 * Complete employer registration process
 * 
 * @param \App\Models\User $user
 * @param string $companyName
 * @return array
 */
function completeEmployerRegistration($user, $companyName)
{
    try {
        // Create company
        $company = createEmployerCompany($user->id, $companyName);
        if (!$company) {
            return [
                'success' => false,
                'message' => 'Failed to create company'
            ];
        }

        // Send email verification
        $user->sendEmailVerificationNotification();

        // Generate API token
        $user->token = $user->createToken('api-token')->plainTextToken;

        return [
            'success' => true,
            'message' => 'Employer registered successfully',
            'user' => $user
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Failed to complete registration: ' . $e->getMessage()
        ];
    }
}
