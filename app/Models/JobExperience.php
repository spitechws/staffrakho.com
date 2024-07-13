<?php

namespace App\Models;

use App\Models\Base\JobExperienceBase;
use stdClass;

class JobExperience extends JobExperienceBase
{

    public static function details($model){
        $temp = new stdClass();
        $temp->id= $model->id;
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
