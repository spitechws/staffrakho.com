<?php

namespace App\Models;

use App\Models\Base\JobExperienceBase;

class JobExperience extends JobExperienceBase
{

    public function saveJobExperience($user_id,$id)
    {
        $model = self::find($id);
        if (empty($model->id)) {
            $model = new self();
            $model->user_id = $user_id;
            $msg = 'Job Experience addedd successfully.';
        } else {
            $msg = 'Job Experience updaed successfully.';
        }
        $model->category_id = request('category_id');
        $model->sub_category_id = request('sub_category_id');
        $model->from_date = date('Y-m-d',strtotime(request('from_date')));
        $model->to_date = date('Y-m-d',strtotime(request('to_date')));
        $model->reason_for_change = request('reason_for_change');
        $model->shop_name = request('shop_name');
        $model->role = request('role');
        $model->save();
        return  $msg;
    }
}
