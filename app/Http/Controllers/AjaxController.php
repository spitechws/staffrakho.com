<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AjaxController extends Controller
{
    private function sendResponse($data, $message = '', $success = true): JsonResponse
    {
        return new JsonResponse([
            'success' => $success,
            'message' => $message,
            'data' => $data,
        ]);
    }
    public function getCity(Request $request)
    {
        $state_id = $request->get('state_id');
        $data = City::where(['state_id' => $state_id])->get();
        return $this->sendResponse($data);
    }
}
