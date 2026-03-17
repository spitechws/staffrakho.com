<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Mail\SendEmail;
use App\Models\Category;
use App\Models\Feedback;
use App\Models\Job;
use App\Models\User;
use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class HomeController extends ApiController
{

    // ------------------------------------------------------------------
    // Public endpoints (no auth required)
    // ------------------------------------------------------------------

    public function publicPopularCategories(Request $request, Category $category)
    {
        $data = $category->popularCategories();
        return $this->sendSuccess('Popular Categories List', $data);
    }

    public function publicJobs(Request $request, Job $job)
    {
        $data = $job->search($request, 0);
        return $this->sendSuccess('Jobs List', $data['data'], $data['pagination']);
    }

    public function publicRecentJobs(Request $request, Job $job)
    {
        $data = $job->recentJobs(0);
        return $this->sendSuccess('Recent Jobs List', $data);
    }

    public function publicJobDetails(Request $request, Job $job, $id)
    {
        $data = $job->details(0, ['j.id' => $id]);
        if (empty($data)) {
            return $this->sendError('Job not found');
        }
        return $this->sendSuccess('Job Details', $data);
    }

    public function publicCompanyProfile(Request $request, ApiService $apiService, $user_id)
    {
        $company = \App\Models\User::with('company')->find($user_id);
        if (empty($company->company)) {
            return $this->sendError('Company not found');
        }
        $model = $apiService->employerDetails($user_id);
        return $this->sendSuccess('Company profile', $model);
    }

    // ------------------------------------------------------------------

    public function feedbackSubmit(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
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
                // Send feedback email to admin
                $user = $request->user();
                $emailBody = $this->formatFeedbackEmailBody($user, $model, $request);
                
                try {
                    Mail::to('feedback@staffrakho.com')->send(new SendEmail([
                        'subject' => 'New Feedback Received - ' . config('app.name'),
                        'body' => $emailBody
                    ]));
                } catch (\Exception $e) {
                    // Log error but don't fail the feedback submission
                    Log::error('Failed to send feedback email: ' . $e->getMessage());
                }
                
                return $this->sendSuccess("Feedback submitted successfully", $model);
            }
        });
    }

    public function popularCategories(Request $request, Category $category)
    {
        $data = $category->popularCategories();
        return $this->sendSuccess('Popular Categories List', $data);
    }

    public function companyProfile(Request $request, ApiService $apiService, $user_id)
    {
        $company = User::with('company')->find($user_id);
        if (empty($company->company)) {
            return $this->sendError('Company not found');
        }
        $model = $apiService->employerDetails($user_id);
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
        return $this->executeWithErrorHandling(function () use ($request, $user) {
            $userId = $request->user()->id;
            $model = User::find($userId);
            
            // Prevent admin user deletion
            if ($model->user_type == USER_TYPE_ADMIN) {
                return $this->sendError('Admin users cannot delete their account.');
            }
            
            $model->tokens()->delete();
            $user->deleteUser($userId);
            return $this->sendSuccess('Account deleted successfully');
        });
    }




    public function resumeDownload(Request $request, $job_seeker_id)
    {
        return $this->executeWithErrorHandling(function () use ($request, $job_seeker_id) {
            $jobSeeker = User::where(['user_type' => USER_TYPE_SEEKER, 'id' => $job_seeker_id])->first();

            if (empty($jobSeeker->profile)) {
                return $this->sendError('Jobseeker not found');
            }

            $filePath = public_path($jobSeeker->profile->resume);
            if (!file_exists($filePath)) {
                return $this->sendError('Jobseeker resume not found');
            }

            return response()->download($filePath);
        });
    }

    /**
     * Format feedback email body for admin notification
     */
    private function formatFeedbackEmailBody($user, $feedback, $request)
    {
        $body = '<h2>New Feedback Received</h2>';
        $body .= '<p><strong>User Name:</strong> ' . htmlspecialchars($user->name) . '</p>';
        $body .= '<p><strong>User Email:</strong> ' . htmlspecialchars($user->email ?? 'N/A') . '</p>';
        $body .= '<p><strong>User Mobile:</strong> ' . htmlspecialchars($user->mobile ?? 'N/A') . '</p>';
        $body .= '<p><strong>User Type:</strong> ' . ($user->user_type == USER_TYPE_SEEKER ? 'Job Seeker' : 'Employer') . '</p>';
        $body .= '<hr>';
        $body .= '<p><strong>Feedback:</strong></p>';
        $body .= '<p>' . nl2br(htmlspecialchars($feedback->feedback)) . '</p>';
        
        if (!empty($feedback->image)) {
            $imageUrl = url($feedback->image);
            $body .= '<p><strong>Attachment:</strong></p>';
            $body .= '<p><a href="' . htmlspecialchars($imageUrl) . '" target="_blank">View Image</a></p>';
            $body .= '<p><img src="' . htmlspecialchars($imageUrl) . '" alt="Feedback Image" style="max-width: 500px;"></p>';
        }
        
        $body .= '<hr>';
        $body .= '<p><strong>Submitted At:</strong> ' . htmlspecialchars($feedback->created_at->format('Y-m-d H:i:s')) . '</p>';
        
        return $body;
    }
}
