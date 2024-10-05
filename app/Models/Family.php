<?php

namespace App\Models;

use App\Models\Base\FamilyBase;
use stdClass;

class Family extends FamilyBase
{

    public static function details($model){
        $temp = new stdClass();
        $temp->id = $model->id;
        $temp->name = $model->name;
        $temp->living_with_you = $model->living_with_you;
        $temp->relation = $model->relation;
        $temp->relation_name = RELATIONS_ARRAY[$model->relation]??'';
        return $temp;
    }
    
    public static function list($aWhere)
    {
        $data = [];
        $aModel=self::where($aWhere)->get();
        foreach($aModel as $model){
            $data[]= self::details($model);
        }
        return $data;
    }
}
