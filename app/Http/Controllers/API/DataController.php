<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class DataController extends ApiController
{

    public function familyRelation(Request $request)
    {
        $model = arrayToObjects(RELATIONS_ARRAY);
        return $this->sendSuccess('Relation List', $model);
    }

    public function category(Request $request)
    {
        $model = Category::where('status', 1)->get();
        return $this->sendSuccess('Category List', $model);
    }

    public function subCategory(Request $request)
    {
        $category_id=$request->get('category_id');
        $model = SubCategory::where(['category_id' => $category_id])->get();
        return $this->sendSuccess('Sub Category List', $model);
    }
}
