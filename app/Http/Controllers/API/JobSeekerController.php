<?php

namespace App\Http\Controllers\API;

use App\Custom\ApiController;
use App\Models\Message;
use App\Models\Profile;
use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class JobSeekerController extends ApiController
{

    public function profile(Request $request, ApiService $apiService)
    {
        $model = $apiService->jobSeekerProfile($request->user()->id);
        return $this->sendSuccess('User details', $model);
    }

    public function notifications(Request $request, Message $message)
    {
        $this->user = $request->user();
        $data = $message->getUsersMessage($this->user->id);
        return $this->sendSuccess('Notifications', $data);
    }

    public function personalDetailsUpdate(Request $request)
    {
        try {
            $request->validate([
                'address' => 'required',              
                'gender' => 'required|'.Rule::in(array_keys(GENDER_ARRAY)),
                'dob' => VALIDATE_DATE_FORMAT,
                'bio' => 'required',
                'skills' => 'required',             
                'zip' => VALIDATE_ZIP,
                'city_id' => VALIDATE_ID,
                'state_id' => VALIDATE_ID,
                'disability' => 'required|'.Rule::in(array_keys(YES_NO_ARRAY)),
                'transport_facility' => 'required|'.Rule::in(array_keys(TRANSPORT_FACILITY)),
                'physically_fit' => 'required|'.Rule::in(array_keys(PHYSICALLY_FIT)),
                'profile_type' =>'required|'.Rule::in(array_keys(PROFILE_TYPE)),
            ]);

            $result = Profile::where('user_id', auth()->user()->id)->update([
                'address' => request('address'),
                'skills' => request('skills'),
                'bio' => request('bio'),
                'dob' => date('Y-m-d', strtotime(request('dob'))),
                'state_id' => request('state_id'),
                'city_id' => request('city_id'),
                'zip' => request('zip'),
                'disability' => request('disability'),
                'transport_facility' => request('transport_facility'),
                'physically_fit' => request('physically_fit'),
                'gender' => request('gender'),
                'profile_type' => request('profile_type'),
            ]);
            if ($result) {
                return $this->sendSuccess("Personal details updated successfully");
            }
        } catch (Throwable $ex) {
            return $this->sendError($ex->getMessage());
        }
    }
}
