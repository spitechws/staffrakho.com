<?php

namespace App\Custom;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

abstract class FrontendController extends Controller
{
    protected function sendResponse($data, $message = '', $success = true): JsonResponse
    {
        return new JsonResponse([
            'success' => $success,
            'message' => $message,
            'data' => $data,
        ]);
    }
}
