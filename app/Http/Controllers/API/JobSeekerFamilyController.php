<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Family;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JobSeekerFamilyController extends ApiController
{

    public function index(Request $request)
    {
        $data = Family::list(['user_id' => $request->user()->id]);
        return $this->sendSuccess('Family list', $data);
    }

    public function store(Request $request, Family $model)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $request->validate([
                'name' => 'required',
                'relation' => 'required|' . Rule::in(array_keys(RELATIONS_ARRAY)),
                'living_with_you' => 'required|' . Rule::in(array_keys(YES_NO_ARRAY))
            ]);

            $model = new Family();
            $model->user_id = $request->user()->id;
            $model->name = $request->name;
            $model->relation = $request->relation;
            $model->living_with_you = $request->living_with_you;
            if ($model->save()) {
                return $this->sendSuccess("Family details added successfully",$model);
            }
        });
    }

    public function show(Request $request, $id)
    {
        return $this->executeWithErrorHandling(function () use ($request, $id) {
            $model = Family::where(['user_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                return $this->sendSuccess('Family details', $model);
            } else {
                return $this->sendError('Family details not found');
            }
        });
    }


    public function update(Request $request, string $id)
    {
        return $this->executeWithErrorHandling(function () use ($request, $id) {
            $model = Family::where(['user_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                $request->validate([
                    'name' => 'required',
                    'relation' => 'required|' . Rule::in(array_keys(RELATIONS_ARRAY)),
                    'living_with_you' => 'required|' . Rule::in(array_keys(YES_NO_ARRAY))
                ]);

                $model->name = $request->name;
                $model->relation = $request->relation;
                $model->living_with_you = $request->living_with_you;
                if ($model->save()) {
                    return $this->sendSuccess("Family details updated successfully",$model);
                }
            } else {
                return $this->sendError('Family details not found');
            }
        });
    }

    public function destroy(Request $request, string $id)
    {
        return $this->executeWithErrorHandling(function () use ($request, $id) {
            $model = Family::where(['user_id' => $request->user()->id, 'id' => $id])->first();
            if (!empty($model->id)) {
                $model->delete();
                return $this->sendSuccess("Family details deleted successfully");
            } else {
                return $this->sendError('Family details not found');
            }
        });
    }
}
