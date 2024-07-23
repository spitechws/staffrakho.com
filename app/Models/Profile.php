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

    public function employeeProfile($userId)
    {
        $aWhere = ['user_id' => $userId];
        $model = Profile::with(['user'])->select(Profile::selectable)->where($aWhere)->first();
        $model->family = Family::where($aWhere)->get();
        $model->jobExperience = JobExperience::with(['category'])->where($aWhere)->get();
        return $model;
    }

    public function searchProfiles(Request $request)
    {
        $id = $request->get('id');
        $query = User::select('users.name','users.mobile','users.email', 'profiles.*')
            ->join('profiles', 'users.id', '=', 'profiles.user_id')
            ->where('users.status', 1);

        $total = $query->count();
        if (!empty($id)) {
            $query->where('profiles.id', $id);
        }

        // Paginate the results      
        $pagination = getPagination($request, $total);
        $jobs = $query->offset($pagination['offset'])->limit($pagination['page_size'])->get();

        return ['pagination' => $pagination, 'jobs' => $jobs];
    }


    public function recentProfiles(Request $request)
    {
        $query = User::select('users.name','users.mobile','users.email', 'profiles.*')
            ->join('profiles', 'users.id', '=', 'profiles.user_id')
            ->where('users.status', 1)
            ->orderBy('profiles.updated_at', 'desc')
            ->take(10);
        return $query->get();
    }

    public function details($jobSeekerId)
    {
        $query = User::select('users.name','users.mobile','users.email', 'profiles.*')
            ->join('profiles', 'users.id', '=', 'profiles.user_id')
            ->where('users.status', 1)
            ->where('users.user_id', $jobSeekerId);
        return $query->first();
    }
}
