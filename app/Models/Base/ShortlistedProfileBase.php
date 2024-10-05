<?php

namespace App\Models\Base;

use App\Custom\BaseModel;
use App\Models\User;

abstract class ShortlistedProfileBase extends BaseModel
{
    protected $table = 'shortlisted_profile';
    protected $fillable = [
        'employer_id',
        'jobseeker_id',
    ];

    protected $hidden = [
        "created_at",
        "updated_at"
    ];

    public function rules()
    {
        return [
            'employer_id' => 'required',
            'jobseeker_id' => 'required',
        ];
    }

    public function search($request)
    {
        $employer_id = $request->get('employer_id');
        $jobseeker_id = $request->get('jobseeker_id');
        $aWhere = [];
        if (!empty($employer_id)) {
            $aWhere[] = ['employer_id', 'LIKE', '%' . $employer_id . '%'];
        }
        if (!empty($jobseeker_id)) {
            $aWhere[] = ['jobseeker_id', '=', $jobseeker_id];
        }
        $data = self::where($aWhere)->orderBy('id', 'desc')->paginate(config('global.page_limit'));
        return $data;
    }

    public function jobseeker(){
        return $this->belongsTo(User::class,'jobseeker_id','id');
    }
}
