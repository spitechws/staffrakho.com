<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Throwable;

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

    /**
     * Execute a callable with error handling that redirects back with error message for web routes
     * or returns JSON error response for API routes
     * 
     * @param callable $callback The callable to execute
     * @return mixed Returns the result of the callback, or a redirect response on exception for web routes,
     *               or JSON error response for API routes
     */
    protected function executeWithErrorHandling(callable $callback)
    {
        try {
            return $callback();
        } catch (Throwable $e) {
            $request = request();
            $isApiRoute = $request->is('api/*') || Route::is('api.*');

            Log::channel('single')->error('executeWithErrorHandling: exception', [
                'path' => $request->path(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            if ($isApiRoute && method_exists($this, 'sendError')) {
                return $this->sendError($e->getMessage());
            }
            
            // Default to web route handling
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}
