<?php

namespace App\Http\Controllers\Api;

use App\Custom\ApiController;
use App\Models\Category;
use App\Models\City;
use App\Models\State;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class DataController extends ApiController
{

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
