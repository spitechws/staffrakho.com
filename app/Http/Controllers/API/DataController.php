<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Category;
use App\Models\City;
use App\Models\Cms;
use App\Models\ErrorLog;
use App\Models\State;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use stdClass;

class DataController extends ApiController
{


    public function errorLog(Request $request, ErrorLog $model)
    {
        $inputs = parent::getParams($request);
        $validator = Validator::make($inputs, $model->rules());

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        $inputs = (object)$inputs;
        $model->project = $inputs->project;
        $model->file = $inputs->file;
        $model->line = $inputs->line;
        $model->error = $inputs->error;
        $model->error_type = $inputs->error_type;
        $model->save();
        return $this->sendSuccess(ERROR_LOG_SUBMITTED, $model);
    }

    public function all(State $state)
    {
        $businessTypes = BUSINESS_TYPES;
        krsort($businessTypes);
        $temp = new stdClass();
        $temp->relations = arrayToObjects(RELATIONS_ARRAY);
        $temp->salaryRange = arrayToObjects(SALARY_RANGE);
        $temp->profileType = arrayToObjects(PROFILE_TYPE);
        $temp->gender = arrayToObjects(GENDER_ARRAY);
        $temp->experiences = arrayToObjects(EXPERIENCE_ARRAY);
        $temp->companyLook = arrayToObjects(COMPANY_LOOK);
        $temp->transportFacility = arrayToObjects(TRANSPORT_FACILITY);
        $temp->workingDays = arrayToObjects(WORKING_DAYS);
        $temp->jobType = arrayToObjects(JOB_TYPE);
        $temp->businessType = arrayToObjects($businessTypes);
        $temp->physicalFit = arrayToObjects(PHYSICALLY_FIT);
        $temp->category = Category::where('status', 1)->get();
        $temp->states = $state->indianStates();
        $temp->education = arrayToObjects(EDUCATION_ARRAY);
        $temp->age_range = arrayToObjects(AGE_RANGE);
        $temp->marrital_status = arrayToObjects(MARRITAL_STATUS_ARRAY);
        $temp->job_looking_status = arrayToObjects(JOB_LOOKING_STATUS);
        $temp->short_term_job_duration = arrayToObjects(SHORT_TERM_JOB_DURATION);
        $temp->yes_no_array = arrayToObjects(YES_NO_ARRAY);
        $temp->profile_type = arrayToObjects(PROFILE_TYPE);
        $temp->active_inactive = arrayToObjects(STATUS_ARRAY);
        return $this->sendSuccess('All Data', $temp);
    }

    public function marritalStatus(Request $request)
    {
        $model = arrayToObjects(MARRITAL_STATUS_ARRAY);
        return $this->sendSuccess('Marrital Status', $model);
    }

    public function ageRange(Request $request)
    {
        $model = arrayToObjects(AGE_RANGE);
        return $this->sendSuccess('Age Range', $model);
    }

    public function readyForShortTermsJob(Request $request)
    {
        $model = arrayToObjects(YES_NO_ARRAY);
        return $this->sendSuccess('Ready for short tems jobs', $model);
    }

    public function education(Request $request)
    {
        $model = arrayToObjects(EDUCATION_ARRAY);
        return $this->sendSuccess('Education List', $model);
    }

    public function cms(Request $request)
    {
        $query = Cms::select(['page_title', 'page_name', 'page_content', 'image', 'id'])
            ->where('device', 'mobile');

        // Filter by page_name if provided
        $pageName = $request->get('page_name');
        if (!empty($pageName)) {
            $query->where('page_name', $pageName);
        }

        $data = $query->get();

        // If specific page_name requested, return single object
        if (!empty($pageName)) {
            if ($data->isEmpty()) {
                return $this->sendError('CMS page not found');
            }

            $item = $data->first();
            $result = (object) [
                'page_title' => $item->page_title,
                'page_content' => $item->page_content,
                'image' => $item->image,
                'id' => $item->id,
                'page_name' => $item->page_name
            ];

            return $this->sendSuccess('CMS Data', $result);
        }

        // Return all pages as associative array
        $result = [];
        foreach ($data as $item) {
            $pageNameKey = $item->page_name;
            $pageData = (object) [
                'page_title' => $item->page_title,
                'page_content' => $item->page_content,
                'image' => $item->image,
                'id' => $item->id
            ];
            $result[$pageNameKey] = $pageData;
        }

        return $this->sendSuccess('CMS Data', $result);
    }

    public function physicalFit(Request $request)
    {
        $model = arrayToObjects(PHYSICALLY_FIT);
        return $this->sendSuccess('Physical FIT List', $model);
    }

    public function transportFacility(Request $request)
    {
        $model = arrayToObjects(TRANSPORT_FACILITY);
        return $this->sendSuccess('Transport Facility List', $model);
    }

    public function familyRelation(Request $request)
    {
        $model = arrayToObjects(RELATIONS_ARRAY);
        return $this->sendSuccess('Relation List', $model);
    }

    public function salaryRange(Request $request)
    {
        $model = arrayToObjects(SALARY_RANGE);
        return $this->sendSuccess('Salary Range', $model);
    }

    public function profileType(Request $request)
    {
        $model = arrayToObjects(PROFILE_TYPE);
        return $this->sendSuccess('Profile Type', $model);
    }

    public function gender(Request $request)
    {
        $model = arrayToObjects(GENDER_ARRAY);
        return $this->sendSuccess('Gender', $model);
    }

    public function experience(Request $request)
    {
        $model = arrayToObjects(EXPERIENCE_ARRAY);
        return $this->sendSuccess('Experience', $model);
    }

    public function companyLook(Request $request)
    {
        $model = arrayToObjects(COMPANY_LOOK);
        return $this->sendSuccess('Company Look', $model);
    }

    public function workingDays(Request $request)
    {
        $model = arrayToObjects(WORKING_DAYS);
        return $this->sendSuccess('Working Days', $model);
    }

    public function jobType(Request $request)
    {
        $model = arrayToObjects(JOB_TYPE);
        return $this->sendSuccess('Job Types', $model);
    }

    public function businessType(Request $request)
    {
        $businessTypes = BUSINESS_TYPES;
        krsort($businessTypes);
        $model = arrayToObjects($businessTypes);
        return $this->sendSuccess('Business Types', $model);
    }


    public function category(Request $request)
    {
        $model = Category::get();
        return $this->sendSuccess('Category List', $model);
    }

    public function subCategory(Request $request)
    {
        $category_id = $request->get('category_id');
        $model = SubCategory::where(['category_id' => $category_id])->get();
        return $this->sendSuccess('Sub Category List', $model);
    }

    public function state(State $state)
    {
        $model = $state->indianStates();
        return $this->sendSuccess('State List', $model);
    }

    public function city(Request $request)
    {
        $state_id = $request->get('state_id');
        $model = City::where(['state_id' => $state_id])->get();
        return $this->sendSuccess('City List', $model);
    }
}
