<?php

namespace App\Custom;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Cms;
use stdClass;
use Symfony\Component\HttpFoundation\JsonResponse;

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

    protected function commonData($pageSlug = '')
    {
        if ($pageSlug)
        {
            $cms = Cms::where('slug', $pageSlug)->first();
            if (empty($cms->id))
            {
                $cms = new stdClass;
                $cms->page_title = config('app.name');
                $cms->page_content = config('app.name');
            }
            $data['cms'] = $cms;
        }
        $data['categoryJobs'] = Category::has('jobs')->limit(5)->where('status', 1)->orderBy('name', 'asc')->get();
        return $data;
    }
}
