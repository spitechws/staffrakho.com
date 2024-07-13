<?php

namespace App\Http\Controllers;

use App\Custom\FrontendController;
use App\Models\City;
use App\Models\SubCategory;
use Illuminate\Http\Request;


class AjaxController extends FrontendController
{

    public function getCity(Request $request)
    {
        $state_id = $request->get('state_id');
        $data = City::where(['state_id' => $state_id])->get();
        return $this->sendResponse("success",$data);
    }

    public function getSubCategory(Request $request)
    {
        $category_id = $request->get('category_id');
        $data = SubCategory::where(['category_id' => $category_id])->get();
        return $this->sendResponse("success",$data);
    }
}
