<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Category;
use App\Models\Company;
use App\Models\Feedback;
use App\Models\Job;
use App\Models\User;
use App\Services\ApiService;
use Exception;
use Illuminate\Http\Request;
use Throwable;

class HomeController extends ApiController
{

    public function feedbackSubmit(Request $request)
    {
        try {

            $request->validate([
                'image' => VALIDATE_PHOTO,
                'feedback' => 'required'
            ]);

            $model = new Feedback();
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $model->image = uploadMedia($file, 'feedback', $model->image);
            }
            $model->user_id = $request->user()->id;
            $model->feedback = $request->feedback;
            if ($model->save()) {
                return $this->sendSuccess("Feedback submitted successfully", $model);
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }

    public function popularCategories(Request $request, Category $category)
    {
        $data = $category->popularCategories();
        return $this->sendSuccess('Popular Categories List', $data);
    }

    public function companyProfile(Request $request, ApiService $apiService, $company_id)
    {
        $company = Company::find($company_id);
        if (empty($company->user_id)) {
            return $this->sendError('Company not found');
        }
        $model = $apiService->employerDetails($company->user_id);
        return $this->sendSuccess('Company profile', $model);
    }


    public function jobs(Request $request, Job $job)
    {
        $data = $job->search($request, $request->user()->id);
        return $this->sendSuccess('Jobs List', $data['data'], $data['pagination']);
    }

    public function recentJobs(Request $request, Job $job)
    {
        $data = $job->recentJobs($request->user()->id);
        return $this->sendSuccess('Recent Jobs List', $data);
    }

    public function recommendedJobs(Request $request, Job $job)
    {
        $data = $job->recentJobs($request->user()->id);
        return $this->sendSuccess('Recommended Jobs List', $data);
    }

    public function jobDetails(Request $request, Job $job, $id)
    {
        $data = $job->details($request->user()->id, ['j.id' => $id]);
        if (empty($data)) {
            return $this->sendError('Job not exist');
        }
        return $this->sendSuccess('Job Details', $data);
    }

    public function deleteAccount(Request $request, User $user)
    {
        $userId = $request->user()->id;
        $model = User::find($userId);
        $model->tokens()->delete();
        $user->deleteUser($userId);
        return $this->sendSuccess('Account deleted successfully');
    }




    public function resumeDownload(Request $request, $job_seeker_id)
    {
        try {
            $jobSeeker = User::where(['user_type' => USER_TYPE_SEEKER, 'id' => $job_seeker_id])->first();

            if (empty($jobSeeker->profile)) {
                return $this->sendError('Jobseeker not found');
            }

            $filePath = public_path($jobSeeker->profile->resume);
            if (!file_exists($filePath)) {
                return $this->sendError('Jobseeker resume not found');
            }

            return response()->download($filePath);
        } catch (Exception $ex) {
            return $this->sendError($ex->getMessage());
        }
    }
}
