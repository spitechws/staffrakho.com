<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use App\Services\ApiService;
use Illuminate\Http\Request;
use Throwable;

class EmployerController extends ApiController
{

    public function profile(Request $request, User $user)
    {
        $model = $user->employerDetails(['user_id'=>$request->user()->id]);
        return $this->sendSuccess('Profile', $model);
    }

    public function applicants(Request $request, Job $job)
    {
        $model =  $job->getMyJobCandidates(['user_id'=>$request->user()->id]);
        return $this->sendSuccess('Applicants', $model);
    }

    public function applicantView(Request $request, ApiService $apiService, $id)
    {
        $jobseeker = User::where(['user_type'=>USER_TYPE_SEEKER,'id'=> $id])->first();
        if(empty($jobseeker->id)){
            return $this->sendError('Profile not found');
        }
        $model = $apiService->jobSeekerProfile($id);
        return $this->sendSuccess('Applicant Details', $model);
    }

    public function logoUpdate(Request $request)
    {
        try {
            $model = Company::where('user_id', $request->user()->id)->first();
            $request->validate([
                'logo' => VALIDATE_PHOTO
            ]);

            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $model->logo = uploadMedia($file, 'company', $model->logo);
            }
            if ($model->save()) {
                return $this->sendSuccess("Company logo updated successfully", $model);
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function bannerUpdate(Request $request)
    {
        try {
            $model = Company::where('user_id', $request->user()->id)->first();
            $request->validate([
                'banner' => VALIDATE_PHOTO
            ]);

            if ($request->hasFile('banner')) {
                $file = $request->file('banner');
                $model->banner = uploadMedia($file, 'company', $model->banner);
            }
            if ($model->save()) {
                return $this->sendSuccess("Company banner updated successfully", $model);
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function interiorPhotoUpdate(Request $request)
    {
        try {
            $model = Company::where('user_id', $request->user()->id)->first();
            $request->validate([
                'photo1' => VALIDATE_NULLABLE_PHOTO,
                'photo2' => VALIDATE_NULLABLE_PHOTO,
                'photo3' => VALIDATE_NULLABLE_PHOTO
            ]);

            if ($request->hasFile('photo1')) {
                $file = $request->file('photo1');
                $model->photo1 = uploadMedia($file, 'company', $model->photo1);
            }
            if ($request->hasFile('photo2')) {
                $file = $request->file('photo2');
                $model->photo2 = uploadMedia($file, 'company', $model->photo2);
            }
            if ($request->hasFile('photo3')) {
                $file = $request->file('photo3');
                $model->photo3 = uploadMedia($file, 'company', $model->photo3);
            }
            if ($model->save()) {
                return $this->sendSuccess("Company interior photo updated successfully", $model);
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function exteriorPhotoUpdate(Request $request)
    {
        try {
            $model = Company::where('user_id', $request->user()->id)->first();
            $request->validate([
                'photo4' => VALIDATE_NULLABLE_PHOTO,
                'photo5' => VALIDATE_NULLABLE_PHOTO,
                'photo6' => VALIDATE_NULLABLE_PHOTO
            ]);

            if ($request->hasFile('photo4')) {
                $file = $request->file('photo4');
                $model->photo4 = uploadMedia($file, 'company', $model->photo4);
            }
            if ($request->hasFile('photo5')) {
                $file = $request->file('photo5');
                $model->photo5 = uploadMedia($file, 'company', $model->photo5);
            }
            if ($request->hasFile('photo6')) {
                $file = $request->file('photo6');
                $model->photo6 = uploadMedia($file, 'company', $model->photo6);
            }
            if ($model->save()) {
                return $this->sendSuccess("Company exterior photo updated successfully", $model);
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }
    
}
