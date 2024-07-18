<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Category;
use App\Models\City;
use App\Models\Cms;
use App\Models\State;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use stdClass;

class DataController extends ApiController
{


    public function all(Request $request, State $state)
    {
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
        $temp->businessType = arrayToObjects(BUSINESS_TYPES);
        $temp->physicalFit = arrayToObjects(PHYSICALLY_FIT);
        $temp->floors = arrayToObjects(FLOOR);
        $temp->category = Category::where('status', 1)->get();
        $temp->states = $state->indianStates();
        return $this->sendSuccess('All Data', $temp);
    }

    public function cms(Request $request)
    {
        $data = Cms::select(['page_title', 'page_name', 'page_content', 'image', 'id'])->where('device', 'mobile')->get();
        // Initialize an empty associative array
        $result = [];

        // Iterate through each item in the data array
        foreach ($data as $item) {
            // Extract page_name and create an object with other data
            $pageName = $item['page_name'];
            $pageData = (object) [
                'page_title' => $item['page_title'],
                'page_content' => $item['page_content'],
                'image' => $item['image'],
                'id' => $item['id']
            ];

            // Assign the object to the key in the result array
            $result[$pageName] = $pageData;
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
        $model = arrayToObjects(BUSINESS_TYPES);
        return $this->sendSuccess('Business Types', $model);
    }

    public function floor(Request $request)
    {
        $model = arrayToObjects(FLOOR);
        return $this->sendSuccess('Floor List', $model);
    }

    public function category(Request $request)
    {
        $model = Category::where('status', 1)->get();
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
