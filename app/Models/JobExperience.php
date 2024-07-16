<?php

namespace App\Models;

use App\Models\Base\JobExperienceBase;
use stdClass;

class JobExperience extends JobExperienceBase
{
    public static function details($model){
        $temp = new stdClass();
        $temp->id = $model->id;
        $temp->category_id = $model->category_id;
        $temp->category = $model->category->name;
        $temp->sub_category_id = $model->sub_category_id;
        $temp->sub_category = $model->subCategory->name;
        $temp->from_date = $model->from_date;
        $temp->to_date = $model->to_date;
        $temp->reason_for_change = $model->reason_for_change;
        $temp->role = $model->role;
        $temp->shop_name=$model->shop_name;
        return $temp;
    }

    public static function list($aWhere)
    {
        $data = [];
        $aModel=self::with(['category'])->where($aWhere)->get();
        foreach($aModel as $model){
            $data[]= self::details($model);
        }
        return $data;
    }
    
}
