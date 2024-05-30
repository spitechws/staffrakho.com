<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function download()
    {
        if (!empty($_GET['file'])) {
            $filePath = public_path($_GET['file']);
            // Check if the file exists
            if (file_exists($filePath)) {
                // Return a file download response
                return response()->download($filePath);
            } else {
                // If the file does not exist, return a 404 response
                return abort(404);
            }
        }
    }

    public function valiateNewUser(array $data)
    {
        $result = [STATUS => true, MESSAGE => ''];
        //checking non empty unique email id
        if (isset($data['email'])) {
            $exist = User::where(['email' => $data['email']])->first();
            if ($exist) {
                $result[MESSAGE] = 'This email id is already registered, try login or register with another email id';
            }
        }

        //checking non empty unique mobile number
        if (isset($data['mobile'])) {
            $exist = User::where(['mobile' =>$data['mobile']])->first();
            if ($exist) {
                $result[MESSAGE] = 'This mobile number is already registered, try login or register with another mobile number';
            }
        }
        $result[STATUS]=empty($result[MESSAGE])?true:false; 
        return $result;
    }

    public function valiateNewCompany(array $data)
    {
        $result = [STATUS => true, MESSAGE => ''];
        //checking non empty unique email id
        if (isset($data['cname'])) {
            $value = $data['cname'];
            $exist = Company::where(['cname' => $value])->first();
            if ($exist) {
                $result[MESSAGE] = 'This company name  :' . $value . ' is already used';
            }
        }         
        $result[STATUS]=empty($result[MESSAGE])?true:false; 
        return $result;    
    }

    public function validateMobileOrEmail($value,$field)
    {
        $result = [STATUS => true, MESSAGE => ''];
        // Regular expression for validating a mobile number (10 digits)
        $mobilePattern = '/^[0-9]{10}$/';
        
        // Check if the value is a valid email or mobile number
        $check=filter_var($value, FILTER_VALIDATE_EMAIL) || preg_match($mobilePattern, $value);
        if(!$check){
            $result[MESSAGE] = 'Please enter either valid email or valid mobile number for field : '.$field;
        }

        $result[STATUS]=empty($result[MESSAGE])?true:false; 
        return $result; 
    }
}
