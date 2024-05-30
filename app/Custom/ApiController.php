<?php

namespace App\Custom;

use App\Http\Controllers\Controller;
use App\Models\User;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

abstract class ApiController extends Controller
{
    protected $user;
    protected function successResponse(
        array|object|null $data,
        $message = null,
        $statusCode = Response::HTTP_OK
    ): JsonResponse {
        $result = [
            'success' => true,
            'message' => $message
        ];
        if (!empty($data)) {
            $result['data'] = $data;
        }
        return new JsonResponse($result, $statusCode);
    }

    protected function errorResponse($message = null, $statusCode = Response::HTTP_BAD_REQUEST): JsonResponse
    {
        return new JsonResponse([
            'success' => false,
            'message' => $message,
        ], $statusCode);
    }
}
