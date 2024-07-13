<?php

namespace App\Http\Controllers\Api;

use App\Custom\ApiController;
use App\Models\JobExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class JobExperienceController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = JobExperience::all();
        return $this->sendSuccess('Work Experience list', $data);
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, JobExperience $model)
    {
        try {
            $inputs = parent::getParams($request);
            $validator = Validator::make($inputs, [
                'currently_working' => ['required', 'integer'],
              
                'company' => 'required',
                'job_title' => 'required',
                'joning_date' => 'required'
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors());
            }
            $inputs = (object)$inputs;
            $inputs->job_seeker_id = $request->user()->id;
            $result = $model->saveWorkExperience($model, $inputs);
            if ($result) {
                return $this->sendSuccess("Work experience added successfully");
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $model = JobExperience::find($id);
            if (!empty($model->id)) {
                return $this->sendSuccess('Work Experience details', $model);
            } else {
                return $this->sendError('Work Experience not found');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $model = JobExperience::where(['job_seeker_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                $inputs = parent::getParams($request);
                $validator = Validator::make($inputs, [
                    'currently_working' => ['required', 'integer'],                    
                    'company' => 'required',
                    'job_title' => 'required',
                    'joning_date' => 'required'
                ]);
                if ($validator->fails()) {
                    return $this->sendError($validator->errors());
                }
                $inputs = (object)$inputs;
                $result = $model->saveWorkExperience($model, $inputs);
                if ($result) {
                    return $this->sendSuccess("Work experience updated successfully");
                }
            } else {
                return $this->sendError('Work Experience not found');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        try {
            $model = JobExperience::where(['job_seeker_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                $model->delete();
                return $this->sendSuccess("Work experience deleted successfully");
            } else {
                return $this->sendError('Work Experience not found');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }
}
