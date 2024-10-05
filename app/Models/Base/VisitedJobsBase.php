<?php
namespace App\Models\Base;
use App\Custom\BaseModel;

abstract class VisitedJobsBase extends BaseModel
{    
    protected $table = 'visited_jobs';
protected $fillable = [
'job_id',
'jobseeker_id',
];

protected $hidden = [
        "created_at",
        "updated_at"
        ];

public function rules()
	{
		return [
'job_id' => 'required',
'jobseeker_id' => 'required',
];
}

    public function search($request)
    {
$job_id = $request->get('job_id');
$jobseeker_id = $request->get('jobseeker_id');
$aWhere = [];
if(!empty($job_id)){
$aWhere[]=['job_id', 'LIKE', '%'.$job_id.'%'];
}if(!empty($jobseeker_id)){
$aWhere[]=['jobseeker_id', '=', $jobseeker_id];
}
$data = self::where($aWhere)->orderBy('id', 'desc')->paginate(config('global.page_limit'));
        return $data;
    }

}