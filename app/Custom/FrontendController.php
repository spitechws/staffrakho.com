<?php

namespace App\Custom;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\Cms;
use App\Models\Company;
use App\Models\Message;
use App\Models\State;
use App\Models\SubCategory;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use stdClass;
use Symfony\Component\HttpFoundation\JsonResponse;

abstract class FrontendController extends Controller
{

    public function __construct(public Message $message)
    {
    }
    protected function loginRedirect()
    {
        if (isAdmin()) {
            return redirect()->to(RouteServiceProvider::ADMIN_HOME);
        } elseif (isEmployer()) {
            return redirect()->to(RouteServiceProvider::EMPLOYER_HOME);
        } elseif (isJobSeeker()) {
            return redirect()->to(RouteServiceProvider::JOB_SEEKER_HOME);
        } else {
            setcookie(COOKIE_USER_ROLE, null, -1); // 24 hrs
            return view('frontend.welcome');
        }
    }


    protected function switchLang($lang = 'en')
    {
        setcookie(COOKIE_ACTIVE_LANG, $lang, time() + 24 * 3600, '/');
        return redirect()->back(); // 24 hrs
    }

    protected function sendResponse($data, $message = '', $success = true): JsonResponse
    {
        return new JsonResponse([
            'success' => $success,
            'message' => $message,
            'data' => $data,
        ]);
    }

    protected function commonData(Request $request, $pageSlug = '')
    {
        if ($pageSlug) {
            $cms = Cms::where('slug', $pageSlug)->first();
            if (empty($cms->id)) {
                $cms = new stdClass;
                $cms->page_title = config('app.name');
                $cms->page_content = config('app.name');
            }
            $data['cms'] = $cms;
        }
        $data['categoryJobs'] = Category::has('jobs')->limit(5)->where('status', 1)->orderBy('name', 'asc')->get();
        $data['companies'] = Company::inRandomOrder()->take(12)->get();
        $data['categories'] = Category::has('jobs')->where('status', 1)->get();
        $data['aSubCategory'] = SubCategory::where('category_id', $request->get('category_id'))->get();
        $data['citiesWithJobs'] = City::whereHas('jobs')->get();
        $data['stateWithJobs'] = State::whereHas('jobs')->get();
        $data['notifications'] = $this->message->jobseekerMessages();
        //debug($data['notifications']);
        $data['aSkill'] = [];
        return $data;
    }
}
