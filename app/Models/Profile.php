<?php

namespace App\Models;

use App\Models\Base\ProfileBase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function searchProfiles(Request $request)
    {
        $id = $request->get('id');

        $sql = "SELECT  *  ";
        $sql .= " FROM profile as p ";
        $sql .= " where j.status = 1";
       
        if (!empty($id)) {
            $sql .= " AND j.id=" . $id;
        }
        $data = DB::select($sql);       
        return $data;
    }

    public function recentProfiles(Request $request)
    {
        $id = $request->get('id');

        $sql = "SELECT  *  ";
        $sql .= " FROM profile as p ";
        $sql .= " where j.status = 1";
       
        if (!empty($id)) {
            $sql .= " AND j.id=" . $id;
        }
        $data = DB::select($sql);       
        return $data;
    }
}
