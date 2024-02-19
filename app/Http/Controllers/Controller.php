<?php

namespace App\Http\Controllers;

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
}
