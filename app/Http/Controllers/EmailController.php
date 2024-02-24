<?php

namespace App\Http\Controllers;

use App\Mail\SendJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function shareJob(Request $request)
    {

        $this->validate($request, [
            'friend_name' => 'required|string',
            'friend_email' => 'required|email',

        ]);

        $homeUrl = url('/');

        $jobId = $request->get('job_id');
        $jobSlug = $request->get('job_slug');
        $jobUrl = $homeUrl . '/' . 'job/' . $jobId . '/' . $jobSlug;

        $data = [
            'your_name' => Auth::user()->name,
            'your_email' => Auth::user()->email,
            'friend_name' => $request->get('friend_name'),
            'title' => $request->get('title'),
            'cname' => $request->get('cname'),
            'position' => $request->get('position'),
            'jobUrl' => $jobUrl,

        ];

        $emailTo = $request->get('friend_email');

        try {

            Mail::to($emailTo)->send(new SendJob($data));

            return redirect()->back()->with('jobmsg', 'Job sent Successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_msg', 'Something went wrong. Please try again later.');
        }
    }
}
