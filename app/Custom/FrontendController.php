<?php

namespace App\Custom;

use App\Http\Controllers\Controller;
use App\Models\Category;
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

    protected function commonData()
    {
        $data['categoryJobs'] = Category::has('jobs')->limit(5)->where('status', 1)->orderBy('name', 'asc')->get();
        return $data;
    }
}
