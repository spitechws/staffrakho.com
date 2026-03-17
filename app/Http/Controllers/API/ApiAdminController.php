<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;

class ApiAdminController extends ApiController
{
    public function dashboard(Request $request)
    {
        return $this->executeWithErrorHandling(function () {
            $data = [
                'total_jobs'      => Job::whereNull('deleted_at')->count(),
                'active_jobs'     => Job::where('status', 1)->whereNull('deleted_at')->count(),
                'featured_jobs'   => Job::where('featured', 1)->whereNull('deleted_at')->count(),
                'total_employers' => User::where('user_type', USER_TYPE_EMPLOYER)->count(),
                'total_seekers'   => User::where('user_type', USER_TYPE_SEEKER)->count(),
                'total_companies' => Company::count(),
                'recent_jobs'     => Job::with('company')->whereNull('deleted_at')
                                        ->orderByDesc('id')->limit(5)->get(),
                'recent_employers' => User::where('user_type', USER_TYPE_EMPLOYER)
                                         ->orderByDesc('id')->limit(5)->get(),
                'recent_seekers'   => User::where('user_type', USER_TYPE_SEEKER)
                                         ->orderByDesc('id')->limit(5)->get(),
            ];
            return $this->sendSuccess('Dashboard', $data);
        });
    }

    public function jobs(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $query = Job::with(['company', 'category'])
                ->whereNull('deleted_at')
                ->orderByDesc('id');

            if ($request->search) {
                $query->where('title', 'like', '%' . $request->search . '%');
            }

            $jobs = $query->paginate(15);
            return $this->sendSuccess('Jobs', $jobs->items(), [
                'total'        => $jobs->total(),
                'per_page'     => $jobs->perPage(),
                'current_page' => $jobs->currentPage(),
                'last_page'    => $jobs->lastPage(),
            ]);
        });
    }

    public function toggleFeature(Request $request, $id)
    {
        return $this->executeWithErrorHandling(function () use ($id) {
            $job = Job::findOrFail($id);
            $job->featured = $job->featured ? 0 : 1;
            $job->save();
            return $this->sendSuccess('Job feature status updated', ['featured' => $job->featured]);
        });
    }

    public function deleteJob(Request $request, $id)
    {
        return $this->executeWithErrorHandling(function () use ($id) {
            $job = Job::findOrFail($id);
            $job->delete();
            return $this->sendSuccess('Job deleted successfully');
        });
    }

    public function employers(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $query = User::with('company')
                ->where('user_type', USER_TYPE_EMPLOYER)
                ->orderByDesc('id');

            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('email', 'like', '%' . $request->search . '%')
                      ->orWhere('mobile', 'like', '%' . $request->search . '%');
                });
            }

            $users = $query->paginate(15);
            return $this->sendSuccess('Employers', $users->items(), [
                'total'        => $users->total(),
                'per_page'     => $users->perPage(),
                'current_page' => $users->currentPage(),
                'last_page'    => $users->lastPage(),
            ]);
        });
    }

    public function seekers(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $query = User::with('profile')
                ->where('user_type', USER_TYPE_SEEKER)
                ->orderByDesc('id');

            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('email', 'like', '%' . $request->search . '%')
                      ->orWhere('mobile', 'like', '%' . $request->search . '%');
                });
            }

            $users = $query->paginate(15);
            return $this->sendSuccess('Seekers', $users->items(), [
                'total'        => $users->total(),
                'per_page'     => $users->perPage(),
                'current_page' => $users->currentPage(),
                'last_page'    => $users->lastPage(),
            ]);
        });
    }

    public function deleteUser(Request $request, $id)
    {
        return $this->executeWithErrorHandling(function () use ($request, $id) {
            $user = User::findOrFail($id);
            if ($user->user_type === USER_TYPE_ADMIN) {
                return $this->sendError('Admin users cannot be deleted');
            }
            $user->tokens()->delete();
            $user->deleteUser($id);
            return $this->sendSuccess('User deleted successfully');
        });
    }

    public function categories(Request $request)
    {
        return $this->executeWithErrorHandling(function () {
            $categories = Category::withCount('jobs')->orderBy('name')->get();
            return $this->sendSuccess('Categories', $categories);
        });
    }

    public function logout(Request $request)
    {
        return $this->executeWithErrorHandling(function () use ($request) {
            $request->user()->currentAccessToken()->delete();
            return $this->sendSuccess('Logged out successfully');
        });
    }
}
