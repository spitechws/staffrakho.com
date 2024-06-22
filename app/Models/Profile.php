<?php

namespace App\Models;

use App\Models\Base\ProfileBase;

class Profile extends ProfileBase
{

    public static function searchByCategory($jobCategoryId = null, $subCategoryId = null)
    {
        $aWhere = [];
        if ($jobCategoryId) {
            $aWhere['category_id'] = $jobCategoryId;
        }
        if ($subCategoryId) {
            $aWhere['sub_category_id'] = $subCategoryId;
        }
        $uniqueUserIds = JobExperience::where($aWhere)
            ->distinct()
            ->pluck('user_id');
        if (!empty($uniqueUserIds)) {
            return Profile::whereIn('user_id', $uniqueUserIds)->paginate(FRONTEND_DEFAULT_PAGE_SIZE);
        } else {
            return [];
        }
    }

    public function employeeProfile($userId){
        $aWhere = ['user_id'=>$userId];
        $model = Profile::with(['user'])->select(Profile::selectable)->where($aWhere)->first();
        $model->family = Family::where($aWhere)->get();
        $model->jobExperience = JobExperience::with(['category'])->where($aWhere)->get();
        return $model;
    }
}
