<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\JobExperience;
use Illuminate\Http\Request;
use Throwable;

class JobExperienceController extends ApiController
{

    public function index(Request $request)
    {
        $data = JobExperience::list(['user_id' => $request->user()->id]);
        return $this->sendSuccess('Job Experience list', $data);
    }

    public function store(Request $request, JobExperience $model)
    {
        try {
            $request->validate([
                'category_id' => VALIDATE_ID,
                'sub_category_id' => VALIDATE_ID,
                'from_date' => VALIDATE_DATE,
                'to_date' => VALIDATE_DATE,
                'reason_for_change' => 'required',
                'shop_name' => 'required',
                'role' => 'required',
            ]);

            $model = new JobExperience();
            $model->user_id = $request->user()->id;
            $model->category_id = request('category_id');
            $model->sub_category_id = request('sub_category_id');
            $model->from_date = date('Y-m-d', strtotime(request('from_date')));
            $model->to_date = date('Y-m-d', strtotime(request('to_date')));
            $model->reason_for_change = request('reason_for_change');
            $model->shop_name = request('shop_name');
            $model->role = request('role');
            if ($model->save()) {
                return $this->sendSuccess("Job Experience added successfully",$model);
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        try {
            $model = JobExperience::where(['user_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                return $this->sendSuccess('Job Experience details', $model);
            } else {
                return $this->sendError('Job Experience not found');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }


    public function update(Request $request, string $id)
    {
        try {
            $model = JobExperience::where(['user_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                $request->validate([
                    'category_id' => VALIDATE_ID,
                    'sub_category_id' => VALIDATE_ID,
                    'from_date' => VALIDATE_DATE,
                    'to_date' => VALIDATE_DATE,
                    'reason_for_change' => 'required',
                    'shop_name' => 'required',
                    'role' => 'required',
                ]);

                $model->category_id = request('category_id');
                $model->sub_category_id = request('sub_category_id');
                $model->from_date = date('Y-m-d', strtotime(request('from_date')));
                $model->to_date = date('Y-m-d', strtotime(request('to_date')));
                $model->reason_for_change = request('reason_for_change');
                $model->shop_name = request('shop_name');
                $model->role = request('role');
                if ($model->save()) {
                    return $this->sendSuccess("Job Experience updated successfully",$model);
                }
            } else {
                return $this->sendError('Job Experience not found');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function destroy(Request $request, string $id)
    {
        try {
            $model = JobExperience::where(['user_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                $model->delete();
                return $this->sendSuccess("Job Experience deleted successfully");
            } else {
                return $this->sendError('Job Experience not found');
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }
}
